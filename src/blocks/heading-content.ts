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

/**
 * heading06 を保存するときに付ける span を外す。付けたまま使うと、二重に付いたり、ほかの装飾に残ったりする。
 * 正規表現では、属性の中の「<span」をタグと取り違えて HTML を壊すことがあるので、要素として外す
 */
export function removeLabel(html: string): string {
  if (!html.includes('heading06-label'))
    return html
  const template = document.createElement('template')
  template.innerHTML = html
  template.content.querySelectorAll('span.heading06-label').forEach(label => label.replaceWith(...label.childNodes))
  return template.innerHTML
}
