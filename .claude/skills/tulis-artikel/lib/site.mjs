import { readFileSync } from 'node:fs';

const filled = value => typeof value === 'string' && value.trim() !== '';
const list = (value, minimum = 0) => Array.isArray(value) && value.length >= minimum;

const zone = timeZone => {
  try { return filled(timeZone) && !!new Intl.DateTimeFormat('en', { timeZone }); } catch { return false; }
};

export const checkSite = site => {
  const problems = [];
  const web = url => typeof url === 'string' && /^https:\/\//i.test(url);
  const languages = list(site.languages, 1) && site.languages.every(l => /^[a-z]{2}$/.test(l)) && new Set(site.languages).size === site.languages.length;
  if (!/^[a-z0-9]+(-[a-z0-9]+)*$/.test(site.key ?? '')) problems.push('key hanya boleh huruf kecil, angka, dan tanda hubung');
  if (!['laravel', 'webhook', 'github'].includes(site.adapter)) problems.push('adapter harus laravel, webhook, atau github');
  if (!/^(?!\/)(?!.*\.\.)[\w./-]*\{slug\}\.json$/.test(site.path ?? '')) problems.push('path harus berakhir {slug}.json dan tanpa ..');
  if (site.domain && !/^[a-z0-9-]+(\.[a-z0-9-]+)+$/.test(site.domain)) problems.push('domain ditulis tanpa https:// dan tanpa garis miring');
  for (const key of ['name', 'tone', 'audience', 'writer_name']) if (!filled(site[key])) problems.push(`${key} kosong`);
  if (!['Person', 'Organization'].includes(site.writer_type)) problems.push('writer_type harus Person atau Organization');
  if (!Number.isInteger(site.max_per_day) || site.max_per_day < 1) problems.push('max_per_day harus angka minimal 1');
  const daily = site.daily_topic;
  if (daily !== undefined && !(Number.isInteger(daily?.from) && daily.from >= 0 && daily.from <= 23 && zone(daily.timezone))) problems.push('daily_topic perlu from (jam 0 sampai 23) dan timezone, misalnya Asia/Makassar');
  if (![undefined, true, false].includes(site.auto_publish)) problems.push('auto_publish harus true atau false');
  for (const key of ['brand_facts', 'trusted_domains']) if (!list(site[key]) || !site[key].every(filled)) problems.push(`${key} harus berupa daftar teks, boleh kosong`);
  if (!languages) problems.push('languages harus kode 2 huruf, tanpa pengulangan');
  else {
    if (!list(site.categories, 1) || site.categories.some(c => !list(c) || c.length !== site.languages.length || c.some(v => !filled(v) || v.length > 100))) problems.push(`setiap isi categories perlu ${site.languages.length} nama, satu per bahasa`);
    if (!list(site.images)) problems.push('images harus berupa daftar, boleh kosong');
    else site.images.forEach((image, i) => {
      if (site.languages.some(l => !filled(image?.alt?.[l]))) problems.push(`images[${i}].alt harus ada untuk setiap bahasa`);
      if (site.adapter === 'laravel' ? !Number.isInteger(image?.image_index) : !web(image?.url)) problems.push(`images[${i}] perlu ${site.adapter === 'laravel' ? 'image_index' : 'url https'}`);
    });
  }
  if (problems.length) throw new Error(`Profil website ${site.key ?? '(tanpa key)'}: ${problems.join('; ')}.`);
  return site;
};

export const readSite = file => {
  let site;
  try {
    site = JSON.parse(readFileSync(file, 'utf8'));
  } catch (error) {
    throw new Error(error.code === 'ENOENT' ? `Profil website tidak ditemukan: ${file}` : `Profil website bukan JSON yang benar (${file}): ${error.message}`);
  }
  return checkSite(site ?? {});
};
