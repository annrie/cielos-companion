import vue from '@vitejs/plugin-vue'
import externalGlobals from 'rollup-plugin-external-globals'
import { defineConfig } from 'vite'

// WordPress が持っているものは束ねず、window.wp を使う
const wpExternals: Record<string, string> = {
  '@wordpress/blocks': 'wp.blocks',
  '@wordpress/element': 'wp.element',
  '@wordpress/block-editor': 'wp.blockEditor',
  '@wordpress/components': 'wp.components',
  '@wordpress/i18n': 'wp.i18n',
  '@wordpress/data': 'wp.data',
}

export default defineConfig({
  base: './',
  publicDir: false,
  plugins: [vue()],
  build: {
    outDir: 'build',
    manifest: 'manifest.json',
    // 束ねた Vue などのライセンス表示
    license: { fileName: 'license.md' },
    target: 'es2018',
    rollupOptions: {
      input: {
        'blocks-editor': 'src/blocks/my-block-editor.ts',
        // 編集画面と表の画面の両方で読む CSS
        'blocks': 'src/blocks/my-block-styles.css',
      },
      external: Object.keys(wpExternals),
      plugins: [externalGlobals(wpExternals)],
      output: {
        entryFileNames: '[name]-[hash].js',
        assetFileNames: '[name]-[hash].[ext]',
      },
    },
  },
})
