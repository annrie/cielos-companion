// 属性の content は HTML の文字列で、編集画面で扱うのは文字だけ。出し入れするときに、ここで変換する

/** 入力された文字を、HTML として保存できる形にする */
export function textToHtml(text: string): string {
  return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
}

/** 保存されている HTML から、文字だけを取り出す。template の中では、画像の読み込みやスクリプトは動かない */
export function htmlToText(html: string): string {
  const template = document.createElement('template')
  template.innerHTML = html
  return template.content.textContent ?? ''
}

/** heading06 を保存するときに付ける span を外す。付けたまま使うと、二重に付いたり、ほかの装飾に残ったりする */
export function removeLabel(html: string): string {
  return html.replace(/<span[^>]*class="heading06-label"[^>]*>([\s\S]*?)<\/span>/gi, '$1')
}
