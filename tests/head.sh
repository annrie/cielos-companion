#!/bin/bash
# head に出る SEO のタグの数を確かめる
# 使い方: tests/head.sh <サイトの URL> [companion|none]
#   companion: 404 は 0 件、ほかのページは 1 件ずつ。検索結果と日付の一覧には canonical だけ無い
#   none     : プラグインも SEO プラグインも無いとき。記事と固定ページに標準の canonical だけが 1 件
base="${1%/}"; mode="${2:-companion}"; ng=0
json() { curl -s --compressed "$base/wp-json/wp/v2/$1"; }
link() { python3 -c 'import json,sys; d=json.load(sys.stdin); print(d[0]["link"] if d else "")'; }
post=$(json 'posts?per_page=1&_fields=link' | link)
# 記事がある年を使う。今年の記事がまだ無いと、今年の一覧は 404 になる
year=$(json 'posts?per_page=1&_fields=date' | python3 -c 'import json,sys; d=json.load(sys.stdin); print(d[0]["date"][:4] if d else "")')
page=$(json 'pages?per_page=1&orderby=id&order=asc&_fields=link' | link)
cat=$(json 'categories?per_page=1&orderby=count&order=desc&_fields=link' | link)
tag=$(json 'tags?per_page=1&orderby=count&order=desc&_fields=link' | link)

check() { # 種類 URL
  local html d c o m want_d want_c want_m
  html=$(curl -s --compressed "$2")
  d=$(grep -o '<meta name="description"' <<<"$html" | wc -l | tr -d ' ')
  c=$(grep -oE '<link rel=.canonical' <<<"$html" | wc -l | tr -d ' ')
  o=$(grep -o 'property="og:title"' <<<"$html" | wc -l | tr -d ' ')
  m=$(grep -o '<!-- Cielos Companion -->' <<<"$html" | wc -l | tr -d ' ')
  case "$mode-$1" in
    companion-404) want_d=0 want_c=0 want_m=0 ;;
    companion-検索結果 | companion-日付) want_d=1 want_c=0 want_m=1 ;;
    companion-*) want_d=1 want_c=1 want_m=1 ;;
    none-記事 | none-固定ページ | none-トップ) want_d=0 want_c=1 want_m=0 ;;
    none-*) want_d=0 want_c=0 want_m=0 ;;
  esac
  if [ "$d$c$o$m" = "$want_d$want_c$want_d$want_m" ]; then r=○; else r=✗; ng=$((ng + 1)); fi
  printf '%s %-10s description %s / canonical %s / og:title %s / 目印 %s\n' "$r" "$1" "$d" "$c" "$o" "$m"
}

check トップ "$base/"
check 記事 "$post"
check 固定ページ "$page"
check カテゴリー "$cat"
check タグ "$tag"
check 検索結果 "$base/?s=a"
check 日付 "$base/$year/"
check 404 "$base/nai-peji-404/"
[ "$ng" = 0 ] && echo 合格 || { echo "不合格 $ng 件"; exit 1; }
