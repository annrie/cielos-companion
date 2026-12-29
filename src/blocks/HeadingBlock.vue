<script setup lang="ts">
import type { CSSProperties } from 'vue'
import { computed, onMounted, ref, watch } from 'vue'
import { htmlToText, textToHtml } from './heading-content'

const props = defineProps<{
  content?: string
  level?: number
  styleVariant?: string
  placeholder?: string
  customClassName?: string
  customStyle?: CSSProperties
}>()

const emit = defineEmits<{
  'update:content': [value: string]
}>()

const headingRef = ref<HTMLElement | null>(null)
const TagName = computed(() => `h${props.level || 2}`)

// styleVariant + customClassName を結合
const headingClass = computed(() => {
  const base = props.styleVariant || 'heading10'
  const custom = props.customClassName || ''
  return custom ? `${base} ${custom}` : base
})

// 画面の文字を content に合わせる。同じなら触らない（触るとカーソルが先頭に戻る）
function showContent() {
  const text = htmlToText(props.content || '')
  if (headingRef.value && headingRef.value.textContent !== text)
    headingRef.value.textContent = text
}
onMounted(showContent)
watch(() => props.content, showContent)

function onInput(e: Event) {
  emit('update:content', textToHtml((e.target as HTMLElement).textContent || ''))
}
</script>

<template>
  <!-- heading06 の場合は span.heading06-label でラップ -->
  <component
    :is="TagName"
    v-if="styleVariant === 'heading06'"
    :class="headingClass"
    :style="customStyle"
  >
    <span
      ref="headingRef"
      class="heading06-label"
      contenteditable="true"
      :data-placeholder="placeholder || '見出しを入力...'"
      @input="onInput"
    />
  </component>
  <component
    :is="TagName"
    v-else
    ref="headingRef"
    :class="headingClass"
    :style="customStyle"
    contenteditable="true"
    :data-placeholder="placeholder || '見出しを入力...'"
    @input="onInput"
  />
</template>

<style scoped>
/* プレースホルダー表示用 */
[contenteditable]:empty:before {
  content: attr(data-placeholder);
  color: var(--c-muted, #999);
  pointer-events: none;
}

[contenteditable]:focus {
  outline: 2px solid var(--c-accent, #3b82f6);
  outline-offset: 2px;
}
</style>
