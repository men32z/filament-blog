{{--
    Estilos de las páginas del blog. CSS plano, sin Tailwind, para que funcionen
    con cualquier layout. Los colores salen de --blog-primary y --blog-accent:
    defínelos en el layout de la app para usar los de la marca.
--}}
<style>
    .fb { --fb-primary: var(--blog-primary, #1d3557); --fb-accent: var(--blog-accent, #b8922e); color: #333; }
    .fb a { text-decoration: none; }
    .fb-page { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }
    .fb-header { margin-bottom: 2rem; }
    .fb-header h1 { color: var(--fb-primary); font-size: 2rem; font-weight: 700; margin: 0 0 .5rem; line-height: 1.3; }
    .fb-header p { color: #666; margin: 0; }
    .fb-breadcrumb { display: flex; align-items: center; gap: .5rem; font-size: .82rem; color: #999; margin-bottom: .75rem; }
    .fb-breadcrumb a { color: var(--fb-accent); }
    .fb-breadcrumb a:hover { text-decoration: underline; }

    .fb-search { display: flex; gap: .75rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
    .fb-search input { flex: 1; min-width: 200px; border: 1px solid #ddd; border-radius: 6px; padding: .55rem 1rem; font: inherit; font-size: .9rem; outline: none; }
    .fb-search input:focus { border-color: var(--fb-accent); }
    .fb-search button { background: var(--fb-accent); color: #fff; border: none; border-radius: 6px; padding: .55rem 1.4rem; font: inherit; font-size: .9rem; font-weight: 600; cursor: pointer; }
    .fb-search button:hover { filter: brightness(.9); }

    .fb-tags { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; margin-bottom: 2rem; }
    .fb-pill { background: #f4f1e8; color: var(--fb-primary); border-radius: 999px; padding: .3rem .9rem; font-size: .8rem; font-weight: 600; transition: background .2s, color .2s; }
    .fb-pill:hover, .fb-pill.active { background: var(--fb-accent); color: #fff; }
    .fb-badge { background: #e8f0f8; color: var(--fb-primary); border-radius: 4px; padding: .2rem .6rem; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
    a.fb-badge:hover { background: var(--fb-accent); color: #fff; }
    .fb-muted { color: #999; font-size: .8rem; }

    .fb-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.75rem; }
    .fb-card { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.07); transition: transform .2s, box-shadow .2s; }
    .fb-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,.12); }
    .fb-card > a { color: inherit; display: block; }
    .fb-card img { width: 100%; height: 185px; object-fit: cover; display: block; }
    .fb-card-body { padding: 1.1rem 1.2rem 1.3rem; }
    .fb-meta { display: flex; flex-wrap: wrap; gap: .75rem; align-items: center; margin-bottom: .5rem; }
    .fb-card h2 { color: var(--fb-primary); font-size: 1.05rem; font-weight: 700; margin: 0 0 .5rem; line-height: 1.4; }
    .fb-card p { color: #666; font-size: .875rem; margin: 0 0 .75rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .fb-empty { text-align: center; padding: 4rem 0; color: #aaa; }

    .fb-pagination { margin-top: 2.5rem; display: flex; justify-content: center; }
    .fb-pagination nav { display: flex; gap: .35rem; }
    .fb-pagination span, .fb-pagination a { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 .6rem; border-radius: 6px; font-size: .875rem; font-weight: 600; }
    .fb-pagination a { color: var(--fb-primary); background: #f4f4f4; }
    .fb-pagination a:hover { background: var(--fb-accent); color: #fff; }
    .fb-pagination span[aria-current="page"] { background: var(--fb-accent); color: #fff; }
    .fb-pagination span:not([aria-current]) { color: #bbb; }

    .fb-cover { width: 100%; max-height: 480px; object-fit: cover; display: block; }
    .fb-article { max-width: 860px; margin: 0 auto; padding: 2.5rem 1.5rem; }
    .fb-article .fb-meta { margin-bottom: 1rem; }
    .fb-article h1 { color: var(--fb-primary); font-size: 2rem; font-weight: 700; margin: 0 0 1rem; line-height: 1.3; }
    .fb-excerpt { color: #666; font-size: 1.05rem; line-height: 1.7; margin: 0 0 2rem; padding-left: 1rem; border-left: 3px solid var(--fb-accent); }
    /* Las reglas de .fb-content no dependen del CSS de la app: con el reset de Tailwind (preflight) las listas y párrafos perderían viñetas y márgenes */
    .fb-content { max-width: 720px; margin: 0 auto; font-size: .975rem; line-height: 1.8; }
    .fb-content p { margin: 0 0 1rem; }
    .fb-content ul { list-style: disc; padding-left: 1.5rem; margin: 0 0 1rem; }
    .fb-content ol { list-style: decimal; padding-left: 1.5rem; margin: 0 0 1rem; }
    .fb-content li { margin-bottom: .25rem; }
    .fb-content h2 { color: var(--fb-primary); font-size: 1.4rem; font-weight: 700; margin: 2rem 0 .75rem; }
    .fb-content h3 { color: var(--fb-primary); font-size: 1.15rem; font-weight: 700; margin: 1.5rem 0 .5rem; }
    .fb-content a { color: var(--fb-accent); text-decoration: underline; }
    .fb-content img { max-width: 100%; height: auto; border-radius: 8px; }
    .fb-content blockquote { border-left: 3px solid var(--fb-accent); margin: 1.5rem 0; padding: .75rem 1.25rem; background: #fafaf7; color: #555; font-style: italic; }
    .fb-content figure { margin: 1.5rem 0; overflow-x: auto; }
    .fb-content table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    .fb-content th, .fb-content td { border: 1px solid #e5e5e5; padding: .5rem .75rem; text-align: left; vertical-align: top; }
    .fb-content th { background: #f7f7f7; color: var(--fb-primary); }
    .fb-article footer { margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid #eee; }
    .fb-related { max-width: 1100px; margin: 0 auto; padding: 0 1.5rem 3rem; }
    .fb-related > h2 { color: var(--fb-primary); font-size: 1.5rem; font-weight: 700; margin: 0 0 1.5rem; }
</style>
