// Used by /tulis-artikel. Reads source pages and checks a finished draft against them.
//   node artikel.mjs baca <url>
//   node artikel.mjs periksa <draft.json>     run from the website's own folder
import { randomUUID } from 'node:crypto';
import { existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { articleProblems, assembleArticle, buildPayload, validatePlan } from './lib/article.mjs';
import { sourceShortage, verifiedFacts } from './lib/facts.mjs';
import { readSite } from './lib/site.mjs';

const LIMIT = 20000;
const NAMED = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ', ndash: '–', mdash: '—', lsquo: '‘', rsquo: '’', ldquo: '“', rdquo: '”', hellip: '…', deg: '°', eacute: 'é' };

const decode = text => text.replace(/&(?:#(\d+)|#x([\da-f]+)|(\w+));/gi, (all, dec, hex, name) => {
  const code = dec ? Number(dec) : hex ? parseInt(hex, 16) : 0;
  if (code) return code <= 0x10ffff ? String.fromCodePoint(code) : ' ';
  return NAMED[name] ?? all;
});

export const htmlToText = html => decode(html
  .replace(/<!--[\s\S]*?-->/g, ' ')
  .replace(/<(script|style|noscript|svg|template|head|title|nav|footer)\b[\s\S]*?<\/\1\s*>/gi, ' ')
  .replace(/<\/?(p|div|li|ul|ol|h[1-6]|br|tr|td|th|table|section|article|blockquote|dt|dd|figcaption)\b[^>]*>/gi, '\n')
  .replace(/<[^>]*>/g, ''))
  .replace(/[ \t\r]+/g, ' ').replace(/ ?\n[ \n]*/g, '\n').trim();

const readPage = async url => {
  if (!/^https?:\/\//i.test(url ?? '')) throw new Error(`Bukan alamat web: ${url}`);
  let response;
  try {
    response = await fetch(url, { signal: AbortSignal.timeout(30000), headers: { 'user-agent': 'Mozilla/5.0 (compatible; article-source-check)', accept: 'text/html,text/plain' } });
  } catch {
    throw new Error(`Halaman tidak dapat dihubungi: ${url}`);
  }
  if (!response.ok) throw new Error(`Halaman menjawab dengan kode ${response.status}: ${url}`);
  const type = response.headers.get('content-type') ?? '';
  if (!/text\/|html/i.test(type)) throw new Error(`Bukan halaman teks (${type || 'jenis tidak diketahui'}): ${url}`);
  const body = await response.text();
  const html = /html/i.test(type) || /^\s*<(!doctype|html)/i.test(body);
  const title = html ? htmlToText(/<title[^>]*>([\s\S]*?)<\/title>/i.exec(body)?.[1] ?? '') : '';
  return { url, title, content: html ? htmlToText(body) : body };
};

const clean = error => error.message.replace(/^\[seo(-retry)?\] /, '');

export const checkDraft = async (draft, site, { read = readPage } = {}) => {
  const problems = [];
  const attempt = run => { try { return run(); } catch (error) { problems.push(clean(error)); return null; } };

  const pages = {};
  for (const { id, url } of Array.isArray(draft.pages) ? draft.pages : []) {
    try { pages[id] = await read(url); } catch (error) { problems.push(error.message); }
  }
  const given = Array.isArray(draft.facts) ? draft.facts : [];
  const ids = given.map(f => f?.id);
  if (ids.some(id => !id) || new Set(ids).size !== ids.length) problems.push('Setiap fakta perlu id yang berbeda, misalnya F1, F2.');
  const real = new Set(verifiedFacts(given, pages));
  for (const fact of given) if (!real.has(fact)) problems.push(`Fakta ${fact?.id ?? '?'}: kutipan tidak ditemukan persis di halaman ${fact?.source_id ?? '?'}.`);
  const facts = [...real].map(f => ({ ...f, url: pages[f.source_id].url, title: pages[f.source_id].title }));
  const shortage = sourceShortage(facts);
  if (shortage) problems.push(shortage);

  const plan = attempt(() => validatePlan(draft.plan, { site }));
  if (!plan) return { problems };
  const articles = site.languages.map((locale, i) => attempt(() => assembleArticle(draft.articles?.[locale], { locale, category: site.categories[plan.category][i] })));
  if (articles.includes(null)) return { problems };

  const shape = article => article.translation.sections.map(s => s.paragraphs.length).join();
  const support = [draft.topic, ...site.brand_facts, ...facts.flatMap(f => [f.quote, f.title])].join('\n');
  const notes = [];
  articles.forEach((article, i) => {
    if (shape(article) !== shape(articles[0])) problems.push(`${site.languages[i]}: jumlah bagian atau paragraf berbeda dari ${site.languages[0]}.`);
    const result = articleProblems(article, { support, allowedIds: i === 0 ? facts.map(f => f.id) : undefined });
    problems.push(...result.problems);
    notes.push(...result.notes);
  });
  const payload = problems.length ? null : attempt(() => buildPayload({ job_id: randomUUID(), site, plan, articles, facts, warnings: notes }));
  return { problems, notes, payload };
};

// Laravel imports a plain list of translations. Other websites read the full v1 file.
export const fileContent = (payload, site) => site.adapter === 'laravel'
  ? payload.article_translations.map(translation => ({ ...payload.article, ...translation }))
  : payload;

const run = async ([command, target]) => {
  if (command === 'baca' && target) {
    const { title, content } = await readPage(target);
    console.log(`# ${title}\n${target}\n\n${content.slice(0, LIMIT)}`);
    if (content.length > LIMIT) console.log(`\n[dipotong: ${content.length - LIMIT} karakter lagi]`);
    return 0;
  }
  if (command === 'periksa' && target) {
    const site = readSite(fileURLToPath(new URL('./website.json', import.meta.url)));
    let draft;
    try { draft = JSON.parse(readFileSync(target, 'utf8')); } catch (error) { throw new Error(`Draft tidak dapat dibaca: ${error.message}`); }
    const { problems, notes, payload } = await checkDraft(draft ?? {}, site);
    const file = payload && site.path.replaceAll('{slug}', payload.article.slug);
    if (file && existsSync(file)) problems.push(`File ${file} sudah ada. Pakai slug lain.`);
    if (problems.length) {
      console.log(`Belum lolos (${problems.length}):\n${problems.map(p => `- ${p}`).join('\n')}`);
      return 1;
    }
    mkdirSync(dirname(file), { recursive: true });
    writeFileSync(file, `${JSON.stringify(fileContent(payload, site), null, 2)}\n`);
    rmSync(target);
    console.log(`Lolos. Tersimpan di ${file}\nSumber: ${payload.article_translations[0].sources.length}, bukti: ${payload.generation.evidence.length}`);
    if (notes.length) console.log(`Catatan:\n${notes.map(n => `- ${n}`).join('\n')}`);
    return 0;
  }
  console.log('Pakai: node artikel.mjs baca <url>  atau  node artikel.mjs periksa <draft.json>');
  return 1;
};

if (import.meta.main) {
  try {
    process.exitCode = await run(process.argv.slice(2));
  } catch (error) {
    console.log(clean(error));
    process.exitCode = 1;
  }
}
