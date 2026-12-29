# ブロックの作り方

このプラグインのブロックは、WordPress のブロックエディタ（React）の中で Vue のコンポーネントを動かしています。ここでは、見出しの装飾を足す手順と、新しいブロックを足す手順を説明します。

Cielos 1.0.49 までは、同じものがテーマの `cielos-block.php` と `src/blocks/` にありました。

## 準備

`wp-content/plugins/` に置いて、ビルドします。

```bash
git clone https://github.com/annrie/cielos-companion.git
cd cielos-companion
pnpm install
pnpm build
```

`pnpm dev` にすると、保存のたびにビルドし直します。編集画面には、再読み込みすると反映されます。

## ファイルの役割

| ファイル | 役割 |
|---|---|
| `includes/blocks.php` | ブロックを WordPress に登録し、`build/manifest.json` を見て JS と CSS を読み込む |
| `src/blocks/my-block-editor.ts` | `registerBlockType()` で、ブロックの設定・編集画面・保存する HTML を決める |
| `src/blocks/*.vue` | 編集画面に出す部品 |
| `src/blocks/my-block-styles.css` | 編集画面と公開画面の両方で読む CSS |
| `src/blocks/heading-styles.css` | 見出しの装飾。編集画面だけで読む |
| `src/blocks/heading-tokens.css` | 見出しの装飾が使う色や大きさの変数。編集画面だけで読む |

見出しの装飾は、公開画面では Cielos テーマの `src/assets/css/heading-styles.css` が受け持ちます。記事の本文にクラスを直接書いた見出しにも使うためです。プラグイン側の2つの CSS は、編集画面で同じ見た目にするための写しです。

## 見出しの装飾を足す

例として、星印と下線の `heading14` を足します。

### 1. CSS を書く

同じ内容を、次の2つのファイルに足します。片方だけだと、編集画面と公開画面の見た目が食い違います。

- テーマの `src/assets/css/heading-styles.css`
- プラグインの `src/blocks/heading-styles.css`

```css
/* heading14: 星印と下線 */
.heading14 {
  position: relative;
  padding: 0 0 0.5em 1.5em;
  border-bottom: 2px solid var(--c-primary);
}

.heading14::before {
  position: absolute;
  left: 0;
  color: var(--c-accent);
  content: "\2605"; /* ★ */
}
```

色はテーマの変数を使うと、ダークモードでも自動で切り替わります。`heading-tokens.css` に無い変数を使ったときは、テーマの `src/assets/css/tokens.css` から定義を写してください。

### 2. 選択肢に足す

`src/blocks/my-block-editor.ts` の `STYLE_OPTIONS` に1行足します。

```ts
{ label: 'Heading 14（星印と下線）', value: 'heading14' },
```

テーマとプラグインをそれぞれビルドし、編集画面で「Uno テーマ見出し」の「スタイル」から選べることを確かめます。

## 新しいブロックを足す

例として、情報・警告・エラー・成功を選べる「アラートブロック」を足します。

### 1. 編集画面の部品を作る

`src/blocks/AlertBlock.vue`:

```vue
<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'

const props = defineProps<{
  type: string
  content: string
}>()

const emit = defineEmits<{
  'update:content': [value: string]
}>()

// 画面の文字を content に合わせる。同じなら触らない（触るとカーソルが先頭に戻る）
const text = ref<HTMLElement | null>(null)
function showContent() {
  if (text.value && text.value.textContent !== props.content)
    text.value.textContent = props.content
}
onMounted(showContent)
watch(() => props.content, showContent)
</script>

<template>
  <div class="alert-block" :class="`alert-${type}`">
    <p
      ref="text"
      contenteditable="true"
      data-placeholder="テキストを入力..."
      @input="emit('update:content', ($event.target as HTMLElement).textContent || '')"
    />
  </div>
</template>

<style scoped>
[contenteditable]:empty::before {
  color: #64748b;
  content: attr(data-placeholder);
}
</style>
```

### 2. ブロックを決める

`src/blocks/my-block-editor.ts` に足します。

```ts
import AlertBlock from './AlertBlock.vue'

registerBlockType('uno/alert', {
  title: 'アラートブロック',
  icon: 'warning',
  category: 'design',

  attributes: {
    content: { type: 'string', source: 'text', selector: '.alert-block p', default: '' },
    alertType: { type: 'string', default: 'info' },
  },

  edit: ({ attributes, setAttributes }: any) => {
    const containerRef: { current: HTMLDivElement | null } = useRef(null)

    // 文字だけは、Vue を作り直さずに渡す。取り消しややり直しも、ここから画面に反映される
    const content: ShallowRef<string> = useRef(shallowRef(attributes.content)).current
    useEffect(() => {
      content.value = attributes.content
    }, [attributes.content])

    // 種類を変えたときは、Vue のアプリを作り直す
    useEffect(() => {
      const app = createApp({
        render: () => h(AlertBlock, {
          'type': attributes.alertType,
          'content': content.value,
          'onUpdate:content': (content: string) => setAttributes({ content }),
        }),
      })
      app.mount(containerRef.current!)
      return () => app.unmount()
    }, [attributes.alertType])

    return createElement(
      'div',
      null,
      createElement(
        InspectorControls,
        null,
        createElement(
          PanelBody,
          { title: 'アラート設定' },
          createElement(SelectControl, {
            label: '種類',
            value: attributes.alertType,
            options: [
              { label: '情報', value: 'info' },
              { label: '警告', value: 'warning' },
              { label: 'エラー', value: 'danger' },
              { label: '成功', value: 'success' },
            ],
            onChange: (alertType: string) => setAttributes({ alertType }),
          }),
        ),
      ),
      createElement('div', { ref: containerRef }),
    )
  },

  save: ({ attributes }: any) => createElement(
    'div',
    { className: `alert-block alert-${attributes.alertType}` },
    createElement('p', null, attributes.content),
  ),
})
```

React と Vue のつなぎ方は、次のとおりです。

1. React が空の `div` を出し、`useRef` でその要素を覚えます
2. 画面に出た後に `useEffect` が動き、その `div` の中で Vue のアプリを始めます
3. 入力は、Vue の `emit` から WordPress の `setAttributes` に渡します
4. ブロックが消えるときや作り直すときに、`return` した関数が Vue のアプリを片付けます

公開画面の HTML は `save` が決めます。ここでは Vue は動きません。

### 3. WordPress に登録する

`includes/blocks.php` の `cielos_companion_register_blocks()` にある名前の一覧に足します。

```php
array( 'uno/my-block', 'uno/theme-heading', 'uno/alert' ),
```

### 4. 見た目を付ける

`src/blocks/my-block-styles.css` に足します。編集画面と公開画面の両方で読まれます。

```css
.alert-block {
  padding: 1rem 1.25rem;
  color: #1f2937;
  background: #eff6ff;
  border-left: 4px solid #0ea5e9;
  border-radius: 0.5rem;
}

.alert-block p {
  margin: 0;
}

.alert-warning {
  background: #fffbeb;
  border-color: #f59e0b;
}

.alert-danger {
  background: #fef2f2;
  border-color: #ef4444;
}

.alert-success {
  background: #f0fdf4;
  border-color: #22c55e;
}
```

UnoCSS は入れていません。`p-4` のようなクラスは編集画面では使えないので、CSS を書いてください。

### 5. 確かめる

```bash
pnpm lint && pnpm typecheck && pnpm build
wp eval-file tests/blocks.php
```

編集画面で「アラートブロック」を足し、種類を変え、文字を入れて保存します。開き直しても内容が残っていることと、公開画面の見た目を確かめます。
