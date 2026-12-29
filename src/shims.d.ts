// 型の情報を持たないもの。WordPress の部品は実行時に window.wp から渡される
declare module '@wordpress/*'

declare module '*.vue' {
  import type { DefineComponent } from 'vue'

  const component: DefineComponent<any, any, any>
  export default component
}
