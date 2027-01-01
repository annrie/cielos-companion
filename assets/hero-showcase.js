// Hero Showcase のナビ。固定する位置、いま見ている見本の目印、端のぼかしを決める
(() => {
  const root = document.documentElement
  const header = document.getElementById('header')
  const menu = document.getElementById('mobile-menu')
  const admin = document.getElementById('wpadminbar')
  const nav = document.querySelector('nav.hero-showcase-nav')
  if (!nav)
    return

  const navSpacer = document.createElement('div')
  navSpacer.setAttribute('aria-hidden', 'true')
  navSpacer.style.display = 'none'
  nav.parentNode?.insertBefore(navSpacer, nav.nextSibling)

  let navDocumentTop = 0

  const syncHeaderOffsets = () => {
    const adminH = admin ? admin.offsetHeight : 0
    // スマホのメニューは #header の中で開くので、その分は数えない(アドレスバーの伸び縮みで、開いたまま測ることがある)
    const headerH = header ? header.offsetHeight - (menu ? menu.offsetHeight : 0) : 64
    // ヘッダー高さに管理バー分を足して、showcase nav の top を確定
    root.style.setProperty('--hero-showcase-nav-top', `${headerH + adminH}px`)
  }

  const updateNavMetrics = () => {
    const navRect = nav.getBoundingClientRect()
    navDocumentTop = navRect.top + window.scrollY
    navSpacer.style.height = `${nav.offsetHeight}px`
  }

  const updateStickyFallback = () => {
    const stickyTop = Number.parseFloat(getComputedStyle(root).getPropertyValue('--hero-showcase-nav-top')) || 0
    const shouldFix = window.scrollY > navDocumentTop - stickyTop
    nav.classList.toggle('is-fixed', shouldFix)
    navSpacer.style.display = shouldFix ? 'block' : 'none'
  }

  const syncAll = () => {
    syncHeaderOffsets()
    // fixed 状態だと位置取得がずれるので一旦解除して測定
    const wasFixed = nav.classList.contains('is-fixed')
    if (wasFixed) {
      nav.classList.remove('is-fixed')
      navSpacer.style.display = 'none'
    }
    updateNavMetrics()
    updateStickyFallback()
  }

  syncAll()
  window.addEventListener('load', syncAll, { once: true })
  window.addEventListener('resize', syncAll, { passive: true })
  window.addEventListener('scroll', updateStickyFallback, { passive: true })

  // 見本が増えて1行に入りきらないので、いま見ている見本のリンクを、帯の中央へ寄せる
  const strip = nav.querySelector('.hero-showcase-nav-inner')
  const links = [...nav.querySelectorAll('.hero-showcase-nav-link')]
  const anchors = [...document.querySelectorAll('.hero-showcase-anchor')]

  const updateFade = () => {
    const rest = strip.scrollWidth - strip.clientWidth - strip.scrollLeft
    strip.style.setProperty('--fade-left', strip.scrollLeft > 4 ? '36px' : '0px')
    strip.style.setProperty('--fade-right', rest > 4 ? '36px' : '0px')
  }

  const calm = window.matchMedia('(prefers-reduced-motion: reduce)')
  const centerLink = (link) => {
    const { left, width } = link.getBoundingClientRect()
    strip.scrollBy({ left: left + width / 2 - strip.getBoundingClientRect().left - strip.clientWidth / 2, behavior: calm.matches ? 'auto' : 'smooth' })
  }
  let current = -1
  const updateCurrent = () => {
    const middle = window.innerHeight / 2
    // 見本はあとから描かれ、それまでは高さが無い。ページの先頭では、数えずに1つ目とする
    const passed = window.scrollY > 0 ? anchors.filter(el => el.getBoundingClientRect().top < middle).length : 1
    const index = Math.max(0, passed - 1)
    if (index === current)
      return
    current = index
    links.forEach((link, i) => {
      if (i === index)
        link.setAttribute('aria-current', 'true')
      else link.removeAttribute('aria-current')
    })
    centerLink(links[index])
  }

  updateFade()
  updateCurrent()
  strip.addEventListener('scroll', updateFade, { passive: true })
  // キーボードで選んだリンクも中央へ寄せる。クリックのときは、押している途中に動かないよう、そのままにする
  strip.addEventListener('focusin', (e) => {
    if (e.target.matches('.hero-showcase-nav-link:focus-visible'))
      centerLink(e.target)
  })
  window.addEventListener('resize', updateFade, { passive: true })
  window.addEventListener('scroll', updateCurrent, { passive: true })
  // 見本が描かれてページの高さが変わったら、数え直す
  new ResizeObserver(updateCurrent).observe(document.body)
})()
