import antfu from '@antfu/eslint-config'

export default antfu({
  ignores: ['build', 'packaged', '**/*.md'],
  pnpm: false,
})
