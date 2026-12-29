import { hostOf, unsupportedNumbers } from './facts.mjs';
import { stylePhrases, withoutDashes } from './style.mjs';

export const line = text => String(text ?? '').replace(/\s+/g, ' ').trim();

// Laravel admin forms may store sources as "name | url" lines, so a pipe inside a name breaks them.
// Some pages have their own address as title. The name of the website says more to a reader.
// Search engines add "[PDF]" in front of a title and cut a long one off with dots.
export const sourceName = (title, url) => {
  const name = line(String(title ?? '').replace(/^\s*\[(?:pdf|docx?|pptx?)\]\s*/i, '').replace(/\||—/g, '-')).slice(0, 120).replace(/[\s-]*(?:\.{3}|…)\s*$/, '').trim();
  return name && !/^(https?:\/\/|www\.)\S*$|^[\w-]+(\.[\w-]+)+(\/\S*)?$/i.test(name) ? name : hostOf(url) || line(url).slice(0, 120);
};

const plainText = text => line(withoutDashes(String(text ?? '')
  .replace(/\[([^\]]*)\]\([^)\s]*\)/g, '$1')
  .replace(/\*\*|__|`/g, '')
  .replace(/^\s*(?:#{1,6}|[-*])\s+/gm, '')));

export const validatePlan = (plan, { site, knownSlugs = [] }) => {
  const problems = [];
  const slug = String(plan?.slug ?? '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80).replace(/-+$/, '');
  if (!slug) problems.push('slug kosong');
  const category = site.categories.findIndex(labels => labels.some(label => label.toLowerCase() === line(plan?.category).toLowerCase()));
  if (category < 0) problems.push('kategori tidak ada di daftar');
  const queries = [...new Set((Array.isArray(plan?.queries) ? plan.queries : []).map(line).filter(Boolean))].slice(0, 5);
  if (queries.length < 3) problems.push('kueri kurang dari 3');
  if (problems.length) throw new Error(`[seo-retry] Rencana artikel tidak valid: ${problems.join(', ')}.`);
  const image = Number.isInteger(plan.image) && site.images[plan.image] ? plan.image : null;
  const overlap = (Array.isArray(plan.overlap) ? plan.overlap : []).filter(s => knownSlugs.includes(s));
  return { slug, category, image, queries, overlap, question: line(plan.question), unclear: plan.unclear === true };
};

// Model output -> plain database fields. Fact IDs are kept aside, never published.
export const assembleArticle = (draft, { locale, category }) => {
  const sections = (Array.isArray(draft?.sections) ? draft.sections : []).map(section => ({
    heading: plainText(section?.heading).slice(0, 255),
    paragraphs: (Array.isArray(section?.paragraphs) ? section.paragraphs : [])
      .map(p => ({ text: plainText(typeof p === 'string' ? p : p?.text), ids: Array.isArray(p?.fact_ids) ? p.fact_ids.map(String) : [] }))
      .filter(p => p.text),
  })).filter(s => s.heading && s.paragraphs.length).slice(0, 40);
  const translation = {
    locale,
    topic: line(category).slice(0, 100),
    title: plainText(draft?.title),
    summary: plainText(draft?.summary),
    meta_title: plainText(draft?.meta_title),
    meta_description: plainText(draft?.meta_description),
    sections: sections.map(s => ({ heading: s.heading, paragraphs: s.paragraphs.map(p => p.text) })),
  };
  const empty = ['topic', 'title', 'summary', 'meta_title', 'meta_description'].filter(key => !translation[key]);
  if (!sections.length) empty.push('sections');
  if (empty.length) throw new Error(`[seo-retry] Artikel ${locale} tidak lengkap: ${empty.join(', ')}.`);
  if (translation.title.length > 255 || translation.meta_title.length > 255) throw new Error(`[seo-retry] Judul artikel ${locale} terlalu panjang.`);
  return { translation, ids: sections.map(s => s.paragraphs.map(p => p.ids)) };
};

// Problems trigger one revision. Notes only become warnings for the human reviewer.
export const articleProblems = ({ translation, ids }, { support, allowedIds }) => {
  const problems = [];
  const notes = [];
  const check = (text, place) => {
    const bad = unsupportedNumbers(text, support);
    if (bad.length) problems.push(`${place}: angka tanpa sumber (${bad.join(', ')})`);
    if (/<\/?[a-z][^>]*>/i.test(text)) problems.push(`${place}: memuat HTML`);
    if (/https?:\/\/|www\./i.test(text)) problems.push(`${place}: memuat alamat web`);
    const stock = stylePhrases(text);
    if (stock.length) problems.push(`${place}: frasa khas AI (${stock.join('; ')}), tulis ulang dengan kalimat biasa`);
  };
  for (const key of ['title', 'summary', 'meta_title', 'meta_description']) check(translation[key], key);
  translation.sections.forEach((section, s) => {
    check(section.heading, `bagian ${s + 1}`);
    section.paragraphs.forEach((text, p) => {
      const place = `bagian ${s + 1} paragraf ${p + 1}`;
      check(text, place);
      if (!allowedIds) return;
      const used = ids[s][p];
      if (used.some(id => !allowedIds.includes(id))) problems.push(`${place}: ID fakta tidak dikenal`);
      else if (!used.length) notes.push(`${place}: tidak menunjuk fakta`);
    });
  });
  if (translation.meta_title.length < 30 || translation.meta_title.length > 60) notes.push(`meta_title ${translation.meta_title.length} karakter (tujuan 30-60)`);
  if (translation.meta_description.length < 70 || translation.meta_description.length > 160) notes.push(`meta_description ${translation.meta_description.length} karakter (tujuan 70-160)`);
  const tag = text => `${translation.locale}: ${text}`;
  return { problems: problems.map(tag), notes: notes.map(tag) };
};

const target = (site, slug, image) => {
  if (site.adapter === 'laravel') return { type: 'laravel' };
  const photo = image ? { url: image.url, alt: Object.fromEntries(site.languages.map(l => [l, image.alt[l]])) } : null;
  if (site.adapter === 'webhook') return { type: 'webhook', image: photo, extra: site.extra ?? {} };
  if (site.adapter === 'github') return { type: 'github', path: site.path.replaceAll('{slug}', slug), image: photo };
  throw new Error('[seo] Jenis website tidak dikenal.');
};

export const buildPayload = ({ job_id, site, plan, articles, facts, warnings }) => {
  const used = new Set(articles.flatMap(a => a.ids.flat(2)));
  const usedFacts = facts.filter(f => used.has(f.id));
  if (!usedFacts.length) throw new Error('[seo-retry] Artikel tidak memakai satu pun fakta terverifikasi.');
  const sources = [...new Map(usedFacts.map(f => [f.url, { name: sourceName(f.title, f.url), url: f.url }])).values()];
  const image = plan.image === null ? null : site.images[plan.image];
  return {
    schema_version: 1,
    job_id,
    article: {
      slug: plan.slug,
      writer_name: site.writer_name,
      writer_type: site.writer_type,
      image_index: site.adapter === 'laravel' ? image?.image_index ?? null : null,
    },
    article_translations: articles.map(a => ({ ...a.translation, sources })),
    target: target(site, plan.slug, image),
    generation: {
      ai_assisted: true,
      warnings: [...new Set(warnings.map(line))],
      evidence: usedFacts.map(f => ({ claim: line(f.claim), quote: line(f.quote), url: f.url })),
    },
  };
};
