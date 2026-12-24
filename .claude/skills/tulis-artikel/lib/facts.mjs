const LINK = String.raw`\[([^\]]*)\]\((?:[^()]|\([^()]*\))*\)`;

export const cleanPage = md => String(md ?? '')
  .replace(new RegExp('!' + LINK, 'g'), ' ')
  .replace(new RegExp(LINK, 'g'), '$1')
  .replace(/[*_`#>|]+/g, ' ')
  .replace(/[ \t]+/g, ' ')
  .trim();

export const plain = text => String(text ?? '').normalize('NFKC').toLowerCase()
  .replace(/[^\p{L}\p{N}]+/gu, ' ').trim();

export const hostOf = url => (/^https?:\/\/([^\/?#\s:@]+)(?::\d+)?(?:[\/?#]\S*)?$/i.exec(String(url ?? ''))?.[1] ?? '')
  .toLowerCase().replace(/^www\./, '');

const inDomain = (host, domain) => host === domain || host.endsWith('.' + domain);

export const selectPages = (results, { trusted = [], exclude = [], max = 8, perDomain = 2 } = {}) => {
  const seen = new Set();
  const count = {};
  const rank = r => (trusted.some(d => inDomain(hostOf(r.url), d)) ? 10 : 0) + (Number(r.rerank_score) || 0);
  return [...results].sort((a, b) => rank(b) - rank(a)).filter(r => {
    const host = hostOf(r.url);
    const key = String(r.url).replace(/#.*$/, '').replace(/\/$/, '');
    if (!host || seen.has(key) || exclude.some(d => d && inDomain(host, d)) || (count[host] ?? 0) >= perDomain) return false;
    seen.add(key);
    count[host] = (count[host] ?? 0) + 1;
    return true;
  }).slice(0, max).map(r => ({ url: r.url, title: r.title ?? '' }));
};

// The quote must appear word for word on the page that the system itself fetched.
export const verifiedFacts = (facts, pages) => (Array.isArray(facts) ? facts : []).filter(fact => {
  const { source_id, claim, quote } = fact ?? {};
  return typeof claim === 'string' && claim.trim() && Object.hasOwn(pages, source_id) && plain(quote).length >= 20 &&
    ` ${plain(pages[source_id].content)} `.includes(` ${plain(quote)} `);
});

// Thousands separators are dropped; a decimal comma equals a decimal point. Single digits are ignored.
const numbers = text => new Set((String(text ?? '').match(/\d[\d.,]*/g) ?? [])
  .map(n => n.replace(/[.,]+$/, ''))
  .map(n => /^\d{1,3}([.,]\d{3})+$/.test(n) ? n.replace(/[.,]/g, '') : n.replace(',', '.'))
  .filter(n => n.replace('.', '').length >= 2));

export const unsupportedNumbers = (text, support) => {
  const known = numbers(support);
  return [...numbers(text)].filter(n => !known.has(n));
};

export const sourceShortage = facts => {
  const pages = new Set(facts.map(f => f.url)).size;
  const hosts = new Set(facts.map(f => hostOf(f.url))).size;
  return facts.length < 6 || pages < 3 || hosts < 2
    ? `Sumber kurang: ${facts.length} fakta dari ${pages} halaman dan ${hosts} website. Minimal 6 fakta, 3 halaman, 2 website.` : '';
};
