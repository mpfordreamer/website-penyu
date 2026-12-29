// Phrases that nearly always mean machine-written text. Words with an honest literal use, such as "journey", are left to the writer.
const PHRASES = [
  /\bin (conclusion|summary)\b,?/i, /\b(all in all|to sum up)\b/i, /\bat the end of the day\b/i,
  /\bin today['’]s [\w-]+(,? [\w-]+)? (world|age|era|landscape)\b/i, /\bin (an|the) (era|age) of\b/i, /\bever-(evolving|changing)\b/i,
  /\bit(['’]s| is) (important|worth|crucial|essential) (to note|noting|to remember)\b/i,
  /\b(in this article|let['’]s (dive|explore|delve)|dive into|deep dive|delv(e|es|ing) into)\b/i,
  /\bnot (just|only|merely)\b[^.!?]{1,80}\b(but|it['’]s|it is|they are)\b/i,
  /\bplay(s|ed|ing)? an? (vital|crucial|pivotal|key|significant|important) role\b/i,
  /\b(a|as a) testament to\b/i, /\ba (myriad|plethora) of\b/i, /\b(game-chang(er|ing)|cutting-edge|seamless(ly)?)\b/i,
  /\b(rich|vibrant) tapestry\b/i, /\bunlock(s|ing)? the (power|secrets?|potential)\b/i, /\blook no further\b/i, /\bwhether you['’]re an? \b/i,
  /\b(sebagai kesimpulan|kesimpulannya|singkatnya)\b/i, /\bdi (era|zaman) (modern|digital|globalisasi|serba|sekarang)\b/i,
  /\b(penting|perlu|patut) (untuk )?(dicatat|diketahui|diingat|digarisbawahi)\b/i,
  /\bmari (kita )?(simak|selami|jelajahi|telusuri|bahas|kenali)\b/i, /\b(dalam|pada|di) artikel ini\b/i,
  /\b(bukan|tidak|tak) (hanya|sekadar|cuma)\b[^.!?]{1,80}\b(tetapi|tapi|melainkan|namun)\b/i,
  /\b(memainkan|memegang|memiliki) peran(an)? (yang )?(sangat )?(penting|vital|krusial|kunci)\b/i,
  /\b(tidak|tak) (dapat|bisa) dipungkiri\b/i, /\bseiring (berjalannya waktu|perkembangan zaman)\b/i, /\bbukti nyata\b/i,
  // Text about the research instead of the subject. The reader sees no list of facts.
  /\b(no|none of the) (listed |available )?(sources?|facts?)\b[^.!?]{0,40}\b(names?|mentions?|says?|states?|confirms?|identif(y|ies))\b/i,
  /\bthe (available |listed )?facts (do|cannot|can|only|describe|say|show)\b/i, /\b(the|this|that)( [\w-]+){0,4} page (says?|states?|mentions?|describes?|does not|refers)\b/i,
  /\b(tidak|tak|belum) ada (sumber|fakta)\b[^.!?]{0,30}\b(menyebut|menyatakan|menjelaskan|memastikan)/i,
  /\bfakta yang (ada|tersedia)\b/i, /\bhalaman( [\w-]+){0,4} (tidak )?(menyebut|menyatakan|menjelaskan)/i,
];

export const stylePhrases = text => PHRASES.map(phrase => phrase.exec(text)?.[0].trim()).filter(Boolean);

// Two digits around a dash are a range. Any other long dash joins two parts of a sentence.
export const withoutDashes = text => text
  .replace(/(\d)\s*(?:—|--)\s*(?=\d)/g, '$1-')
  .replace(/^\s*(?:—|–|--)\s*|\s*(?:—|--)\s*$/gm, '')
  .replace(/\s*—\s*|\s+(?:--|–)\s+(?!\d)|(?<=\w)--(?=\w)/g, ', ')
  .replace(/,\s*(?=[,.;:!?])/g, '');
