## [2.11.1](https://github.com/NoiXdev/marketix/compare/v2.11.0...v) (2026-12-30)


### Bug Fixes

* **deps:** patch vulnerable composer packages ([f6fb3a0](https://github.com/NoiXdev/marketix/commit/f6fb3a00cf7995c599e6633e86bd7403204c9c3a))
* **deps:** patch vulnerable npm packages ([0a89a0f](https://github.com/NoiXdev/marketix/commit/0a89a0f0aea07be1e4839680e5a50e78040164d4))
* **docker:** give horizon and scheduler their own healthchecks ([1e403ef](https://github.com/NoiXdev/marketix/commit/1e403efe0e44a8ff720e0f6ed86e2bbb6e938131))

## [2.11.0](https://github.com/NoiXdev/marketix/compare/v2.10.4...v2.11.0) (2026-12-23)


### Features

* **traefik:** make entrypoint, cert resolver and service name configurable ([b031eeb](https://github.com/NoiXdev/marketix/commit/b031eeb110e0acae6d1d174c8902d3de7bc68ba9))


### Bug Fixes

* **docker:** let the queue worker write the Traefik routes ([efadb7b](https://github.com/NoiXdev/marketix/commit/efadb7b5046b1cdf6005af14cee3e21604c0014b))
* **domains:** report DNS as ok when the domain reaches the app ([48d1f51](https://github.com/NoiXdev/marketix/commit/48d1f5124d0b45f38e5759f2bc2c19fcf593ede9))
* **traefik:** regenerate routes only after the domain is saved ([dcd1baf](https://github.com/NoiXdev/marketix/commit/dcd1bafb2e5334b99ed0f2948d9b49ca687cde90))

## [2.10.4](https://github.com/NoiXdev/marketix/compare/v2.10.3...v2.10.4) (2026-12-23)

## [2.10.3](https://github.com/NoiXdev/marketix/compare/v2.10.2...v2.10.3) (2026-12-17)


### Features

* init ddev sync addon ([eae5722](https://github.com/NoiXdev/marketix/commit/eae57221c1c90bd00ccfa95741d077c092626139))


### Bug Fixes

* **docker:** require PHP 8.4.29 base image ([7553e89](https://github.com/NoiXdev/marketix/commit/7553e89b239e0524231d1013ac3401caacb6ecc0))

## [2.10.2](https://github.com/NoiXdev/marketix/compare/v2.10.1...v2.10.2) (2026-11-19)

## [2.10.1](https://github.com/NoiXdev/marketix/compare/v2.10.0...v2.10.1) (2026-10-28)


### Bug Fixes

* **favicon:** fall back to the www host when the apex has no icon ([bcf0ff1](https://github.com/NoiXdev/marketix/commit/bcf0ff15b4ad520539b6c5400216a183b507d3fc))

## [2.10.0](https://github.com/NoiXdev/marketix/compare/v2.9.0...v2.10.0) (2026-10-28)


### Features

* **analytics:** count hits from data center networks as bots ([a0f5766](https://github.com/NoiXdev/marketix/commit/a0f576684d7c95dcdc76bc1b51922d0c5de8e5f7))
* **analytics:** send nothing from automated browsers ([d78eab4](https://github.com/NoiXdev/marketix/commit/d78eab415aa44860ea303b12ec6cbb9e1d0eca5c))
* **privacy:** describe the data center lookup in the notice ([11b255a](https://github.com/NoiXdev/marketix/commit/11b255aeb46cf7b9325d284a7deed388e11df31b))


### Bug Fixes

* **geoip:** stop the lookup command from failing on localized place names ([5db5216](https://github.com/NoiXdev/marketix/commit/5db52161f20363325b55f096feb648737bb0c769))

## [2.9.0](https://github.com/NoiXdev/marketix/compare/v2.8.0...v2.9.0) (2026-10-23)


### Features

* add analytics annotations with custom comparison periods ([6522bf5](https://github.com/NoiXdev/marketix/commit/6522bf5948ba0d0ccc3f1b841559ef9de700424f))
* show colored browser and os icons ([e2f9016](https://github.com/NoiXdev/marketix/commit/e2f9016064561e5d1b8afeca7c2c862b931d7b77))
* show flags next to visitor languages ([434edc2](https://github.com/NoiXdev/marketix/commit/434edc288717df1793a70ee4ea5b2f91e5e51950))


### Bug Fixes

* keep full language codes from accept-language headers ([a33b318](https://github.com/NoiXdev/marketix/commit/a33b318a176cffc4374b67d9afda1e60a67df67b))

## [2.8.0](https://github.com/NoiXdev/marketix/compare/v2.7.1...v2.8.0) (2026-10-23)


### Features

* improve analytics clarity, comparisons and breakdowns ([89cd2ad](https://github.com/NoiXdev/marketix/commit/89cd2ad4dc0d5667592a9d25c50e8a3c79060a3f))
* keep current module when switching projects ([72689e6](https://github.com/NoiXdev/marketix/commit/72689e6c12b2a5ca89f53361828b9eff46ddab51))
* track clicks on phone and email links ([aacbdeb](https://github.com/NoiXdev/marketix/commit/aacbdebbc2ab4887eb807228f931e09531e2aaa4))


### Bug Fixes

* align mcp analytics comparisons with the dashboard ([de157f2](https://github.com/NoiXdev/marketix/commit/de157f28c6b76cdd0da1684a7e15c625e3a65a79))
* keep contact link tracking off for existing sites ([47e4f56](https://github.com/NoiXdev/marketix/commit/47e4f56d90a013f813a181aa6fd02bc58768af82))
* match referrer filters against merged referrer domains ([f2c7dff](https://github.com/NoiXdev/marketix/commit/f2c7dffc965fb6bdf0d944f8be2776a7059596c3))
* rate limit the analytics breakdown endpoint ([e4367e6](https://github.com/NoiXdev/marketix/commit/e4367e6305a68f3a5ab1785d57a1926d8d66cb15))

## [2.7.1](https://github.com/NoiXdev/marketix/compare/v2.7.0...v2.7.1) (2026-10-21)


### Bug Fixes

* **docker:** refuse to build an image with PHP below 8.4.27 ([3f28a4b](https://github.com/NoiXdev/marketix/commit/3f28a4b645dd477b4c6b6611c463112b4c15e590))

## [2.7.0](https://github.com/NoiXdev/marketix/compare/v2.6.0...v2.7.0) (2026-10-19)


### Features

* **admin:** record the client a project is run for ([9ad71f7](https://github.com/NoiXdev/marketix/commit/9ad71f71b8f504df750815ff631cfef4f2cdd2ad))
* **admin:** store agency and hosting provider details ([ec35d82](https://github.com/NoiXdev/marketix/commit/ec35d82664fa5fa85cc9fdc6a77620ca3d1457de))
* **analytics:** add commands to export and delete a visitor's data ([e9a8e8f](https://github.com/NoiXdev/marketix/commit/e9a8e8f7924181fc72e5a34db9f340763c7d81d5))
* **analytics:** add hybrid tracking mode with cookie after consent ([e557d85](https://github.com/NoiXdev/marketix/commit/e557d85540d6b2b85c6ea3f8476064d3fc85abdf))
* **analytics:** carry over only the campaign source when a visitor consents ([6e54f66](https://github.com/NoiXdev/marketix/commit/6e54f6663e69105470a45406c23007ad7ba33e71))
* **analytics:** scope the anonymous visitor hash to each site and project ([6e0be30](https://github.com/NoiXdev/marketix/commit/6e0be30f52b6693e9bb3b9b5fbc6868d11980c88))
* **auth:** add support login links via artisan command ([fb191b8](https://github.com/NoiXdev/marketix/commit/fb191b824362c4f4ffb05ee5c63545b29a89c601))
* **privacy:** add the notice generator to the data privacy page ([751e9da](https://github.com/NoiXdev/marketix/commit/751e9da508901a765ce557472bb809efd0e616a4))
* **privacy:** compose a GDPR notice from a project's configuration ([02dca9a](https://github.com/NoiXdev/marketix/commit/02dca9a4e17ecf1533f032f47326239a5686a535))
* **privacy:** describe what a project actually processes ([c12864e](https://github.com/NoiXdev/marketix/commit/c12864ef0bdf48dcbb7cca631638588506c6f1e5))
* **privacy:** replace the static notice snippet with a pointer to the generator ([f4f9514](https://github.com/NoiXdev/marketix/commit/f4f9514e8209a65319644a6a55ce5f7fe443e576))
* **privacy:** serve the generated notice from a project endpoint ([5fa413e](https://github.com/NoiXdev/marketix/commit/5fa413ebe8783a9b847028c6b857e10232c84c77))
* **privacy:** translate the notice into English, French and Dutch ([a9c5294](https://github.com/NoiXdev/marketix/commit/a9c5294e4de5daf0b59a40c1eef6956895cc9328))
* **privacy:** warn about consentless pixels and cookies ([5ae64cd](https://github.com/NoiXdev/marketix/commit/5ae64cd925654ed6c6b4e9bc96c6a334c2dd55ac))
* **sites:** show tracking mode cards side by side when they fit ([e5e8ca1](https://github.com/NoiXdev/marketix/commit/e5e8ca1c06642470c44694bcd4cc71fff11ad7a9))


### Bug Fixes

* **docs:** correct false privacy claims about cookies and referrers ([4790082](https://github.com/NoiXdev/marketix/commit/47900822112a1acbb49792e809bac431bbba15d1))
* overflow in body ([89984e5](https://github.com/NoiXdev/marketix/commit/89984e52880f7aa9a32f1ff324f1681a23d99d72))
* **privacy:** drop GeoIpService.hasDatabase, reuse isAvailable ([c2ecdc2](https://github.com/NoiXdev/marketix/commit/c2ecdc26b8fa795271c7afbeac99cbce2775d091))
* **privacy:** keep the generator warnings in the interface language ([f098038](https://github.com/NoiXdev/marketix/commit/f09803894beb73a2c0b1131306e1385e8e9f595f))
* **privacy:** never assert consent for server-side click recording ([2218d21](https://github.com/NoiXdev/marketix/commit/2218d21c81a4163c1f3308828c612ee508ea107b))
* **privacy:** never let the notice deny a transfer that really happens ([86d404d](https://github.com/NoiXdev/marketix/commit/86d404df75aaff3938b9ef4d9e2881e6c369d727))
* **privacy:** pick the rights list by what consent actually governs ([18be5c9](https://github.com/NoiXdev/marketix/commit/18be5c9baa58a51c3d7f80fd4062484c964877da))
* **privacy:** restore the comma in the English anonymous-scope clause ([8cbd4bb](https://github.com/NoiXdev/marketix/commit/8cbd4bbadf7ac23e3f40bc6718e326d22b895513))
* **privacy:** stop offering a stale notice next to the generator error ([dfb2809](https://github.com/NoiXdev/marketix/commit/dfb2809dd260e54e06cd589e5d31e4233fe15e16))

## [2.6.0](https://github.com/NoiXdev/marketix/compare/v2.5.2...v2.6.0) (2026-10-12)


### Features

* **analytics:** let users favorite sites and list favorites first ([71b34db](https://github.com/NoiXdev/marketix/commit/71b34dbc6e2744984d36ff6cfeff210d0879a11d))
* **analytics:** only accept hits from the site's own hostnames ([ad4cb3c](https://github.com/NoiXdev/marketix/commit/ad4cb3c4f1ecb0d170857b4c41183d27935b5c55))
* **analytics:** report days and hours in each site's time zone ([8b5d213](https://github.com/NoiXdev/marketix/commit/8b5d2132182c454275c620435ba20f1c6cc84807))
* full-width create and edit pages with a sticky action sidebar ([9264666](https://github.com/NoiXdev/marketix/commit/926466645f2ec8b5b6c77446f197c8a55ff25dd4))
* move links, QR codes, domains, sites, pixels and QR templates to another project ([a1b0745](https://github.com/NoiXdev/marketix/commit/a1b07455f9aa06f6b6479f9cae0ada853fce3f5c))
* paginate and search the link, QR code, domain and pixel lists ([65a0f93](https://github.com/NoiXdev/marketix/commit/65a0f9326ecdddbdd4bb6858084013d563aafa38))


### Bug Fixes

* **activity:** translate activity descriptions and log names ([086afdc](https://github.com/NoiXdev/marketix/commit/086afdc3b3567581c65e985642592454017c0b9e))
* **analytics:** count visitors in location and technology breakdowns ([7178b6a](https://github.com/NoiXdev/marketix/commit/7178b6a43fc29435a853c903bd11cf45086f83e9))
* **domains:** keep domain names unique across projects ([ed3042d](https://github.com/NoiXdev/marketix/commit/ed3042d4c1cb17d6150133aabb9755fe28624066))
* **i18n:** replace longer placeholders before their prefixes ([27f2f51](https://github.com/NoiXdev/marketix/commit/27f2f51363b9e21ef7a6b963d75809240fb4d0fc))
* keep the page size picker compact and on one line ([c5893e8](https://github.com/NoiXdev/marketix/commit/c5893e87a6466756ffe4a9b850c36cc38cccca47))
* **links:** allow reusing the slug of a deleted link ([42bacaf](https://github.com/NoiXdev/marketix/commit/42bacaf3cb03c31336b484be89af94e0c2dc85fe))
* **links:** tidy up the link detail header ([15c34bd](https://github.com/NoiXdev/marketix/commit/15c34bd2b33ac433463a6e894cbfdcde91e30b09))
* show a pointer cursor on all enabled buttons ([80893d2](https://github.com/NoiXdev/marketix/commit/80893d27b13637cf7d9c29c6a62da826ce263426))
* translate flash messages ([7059dd0](https://github.com/NoiXdev/marketix/commit/7059dd0f70f6ff425ecb5c753e380a5e5199bb24))
* translate login, two-factor and link password messages ([db433be](https://github.com/NoiXdev/marketix/commit/db433be9700b3219dbbfa580db1825866ad91c29))

## [2.5.2](https://github.com/NoiXdev/marketix/compare/v2.5.1...v2.5.2) (2026-10-12)


### Features

* **analytics:** show place names in the UI language ([4de81d8](https://github.com/NoiXdev/marketix/commit/4de81d8e39597495ed98ccefbdaa641026b7bf11))
* refresh Cloudflare IP ranges daily ([11decd5](https://github.com/NoiXdev/marketix/commit/11decd510a654a0e8cf825389c61e829951583dd))

## [2.5.1](https://github.com/NoiXdev/marketix/compare/v2.5.0...v2.5.1) (2026-10-07)


### Bug Fixes

* resolve the visitor IP behind Cloudflare ([aef4050](https://github.com/NoiXdev/marketix/commit/aef405033459e7416f5842ec3d5deae518896610))

## [2.5.0](https://github.com/NoiXdev/marketix/compare/v2.4.1...v2.5.0) (2026-10-06)


### Features

* **analytics:** add conversion funnels with step-by-step drop-off ([5d33ec8](https://github.com/NoiXdev/marketix/commit/5d33ec824570c095d4ad09bd7b85bda216c6ec1c))
* **analytics:** add GA4-style engagement rate to KPIs, chart and channels ([c579f21](https://github.com/NoiXdev/marketix/commit/c579f21397c40115686b56e42c41d8596054f11e))
* **analytics:** add realtime view for the last 30 minutes ([a90c002](https://github.com/NoiXdev/marketix/commit/a90c00286527d9297f224aa13078afb93e0b8bd7))
* **analytics:** add region and city breakdowns ([82e182f](https://github.com/NoiXdev/marketix/commit/82e182f01676afcb72cadf000991d17eddaf24dd))
* **analytics:** add revenue reporting based on purchase events ([626c508](https://github.com/NoiXdev/marketix/commit/626c508eb1202b147f1d615c9cd9e6417f04fb9f))
* **analytics:** distinguish new and returning visitors ([b3b1011](https://github.com/NoiXdev/marketix/commit/b3b1011f604d81de81df7d56e4fd02e974548047))
* **analytics:** goal conditions on event properties and goal values ([f8570df](https://github.com/NoiXdev/marketix/commit/f8570df8dc932269c998fa35b9ed3b6973196ba2))
* **analytics:** highlight tracking snippet and show setup banner until first visit ([97b3140](https://github.com/NoiXdev/marketix/commit/97b3140c9b5c5c29e6c5a77bf4069434a880439d))
* **analytics:** make analytics pages mobile ready ([90463d0](https://github.com/NoiXdev/marketix/commit/90463d0e6d9b797833c0b8b1158bc33525d220f6))
* **analytics:** record page titles and hostnames ([6527ea3](https://github.com/NoiXdev/marketix/commit/6527ea38709693160200d55ac6abe8ceb7e6ba88))
* **analytics:** redesign site create and edit forms ([3c78c31](https://github.com/NoiXdev/marketix/commit/3c78c31fe3a3fdd8963882a033f842333220f841))
* **analytics:** redesign site overview as cards with 30-day stats ([d41439f](https://github.com/NoiXdev/marketix/commit/d41439f2bcc2443867dfd97d6a2ffbb7a5060979))
* **analytics:** require typing the site name before deleting a site ([6ce396f](https://github.com/NoiXdev/marketix/commit/6ce396fdd6d26ce0fa7dd13e2dfb0c95ddf39b71))
* **analytics:** show comparison period as dashed lines in the visitors chart ([eec3124](https://github.com/NoiXdev/marketix/commit/eec312441f10e9a3dffc1087e965f30f8076b55c))
* **analytics:** unify empty states and highlight tracking code snippets ([e284f95](https://github.com/NoiXdev/marketix/commit/e284f95ca6bc2fa05b7c117bf7d535183517bbf6))
* **links:** tag short links and QR codes with UTM parameters ([f11a08d](https://github.com/NoiXdev/marketix/commit/f11a08d01b24056f06fcdc51b0fed47325f6c066))
* **mcp:** expose web analytics through the MCP server ([abf1725](https://github.com/NoiXdev/marketix/commit/abf1725b7ad65c7b40c6063d0af7597b2fe0c077))
* **ui:** add mobile navigation drawer ([f112892](https://github.com/NoiXdev/marketix/commit/f112892a0e5b31e2f3490f86e85f28180f7e1a86))
* **ui:** move analytics into its own sidebar section ([e891388](https://github.com/NoiXdev/marketix/commit/e891388768016624c0df071fc2bd5f55caca3cd2))
* **ui:** replace SweetAlert with a themed confirmation dialog ([657214d](https://github.com/NoiXdev/marketix/commit/657214dc2785a31dcc14bd74c527c972ccfd5c28))
* **ui:** style scrollbars to match the active theme ([24e1906](https://github.com/NoiXdev/marketix/commit/24e19062ae8614c727105a4c73169f2f196b5a3d))


### Bug Fixes

* **dashboard:** stack widgets on small screens ([9c02755](https://github.com/NoiXdev/marketix/commit/9c027552cf324a7b018e7ef1fb6473c518288c15))
* **ui:** localize confirmation dialogs ([ea81a9d](https://github.com/NoiXdev/marketix/commit/ea81a9d1904a68dd77c3fa648973234743c6e2de))

## [2.4.1](https://github.com/NoiXdev/marketix/compare/v2.4.0...v2.4.1) (2026-10-06)


### Bug Fixes

* **sidebar:** highlight active nav item on subpages ([0e6f2b1](https://github.com/NoiXdev/marketix/commit/0e6f2b194aa37c6e4711380c02b01af5a913a723))

## [2.4.0](https://github.com/NoiXdev/marketix/compare/v2.3.0...v2.4.0) (2026-10-05)


### Features

* **analytics:** add chart metric toggles, dashboard filters, period comparison and new insights ([715cc7f](https://github.com/NoiXdev/marketix/commit/715cc7f800f2ce8aac2fe75ddcb5cafbddf44e5e))
* **analytics:** add custom date ranges, year-over-year comparison and chart intervals ([d30e184](https://github.com/NoiXdev/marketix/commit/d30e184d489c8e3b06975d3e6ecb1cd90ee8cf97))
* **analytics:** render heatmap in viewer timezone and share the map color scale ([632c8ff](https://github.com/NoiXdev/marketix/commit/632c8ffb997210bc5baaecc848a689e0bfaa7f57))
* **analytics:** track SPA navigation, engagement and enhanced measurement events ([c5b2df0](https://github.com/NoiXdev/marketix/commit/c5b2df096380c4acf8d935ef6394e8383f8d7846))
* localize country names and show flags in world map tooltips ([8b8ad6f](https://github.com/NoiXdev/marketix/commit/8b8ad6f8898e27ce1351287e9c28d2af12e1610a))
* **seeders:** add analytics demo data seeder ([f3b172c](https://github.com/NoiXdev/marketix/commit/f3b172cfa2c63aebc26aa5af26bed122a4acdfd3))

## [2.3.0](https://github.com/NoiXdev/marketix/compare/v2.2.0...v2.3.0) (2026-10-02)


### Features

* **dashboards:** CRUD + reorder with widget sanitize/clamp ([bdf1d80](https://github.com/NoiXdev/marketix/commit/bdf1d8012e3ca286cc2ee1f3c00e736c4491543d))
* **dashboards:** dashboard index lists user dashboards + active ([ee7d83b](https://github.com/NoiXdev/marketix/commit/ee7d83b26e8023508e486f01ea6a694603ca3d1e))
* **dashboards:** dashboards table + model ([2373e64](https://github.com/NoiXdev/marketix/commit/2373e649c8c2d88153d9d06dc2802bc98dedea72))
* **dashboards:** edit mode — drag/resize/add/remove/configure autosave ([cbcb8e1](https://github.com/NoiXdev/marketix/commit/cbcb8e11126df774b190da6736c5f549ab9b6ba4))
* **dashboards:** grid page shell + dashboard switcher (view mode) ([bc8c757](https://github.com/NoiXdev/marketix/commit/bc8c757329b073ba2ba914ea0a4ff08f03774767))
* **dashboards:** i18n for widgets + dashboard UI (en/de/fr/nl) ([e5e6d88](https://github.com/NoiXdev/marketix/commit/e5e6d889259d2d004a0954ca6b1aefc5baf5aed6))
* **dashboards:** lazy default dashboard resolver ([b24c60f](https://github.com/NoiXdev/marketix/commit/b24c60f5fb9be95b52bff85e14ac6dcc85cdacf1))
* **dashboards:** per-widget "hide card frame" option ([0ab191c](https://github.com/NoiXdev/marketix/commit/0ab191c15781c77569e1ba9a891b43fafe0a6e7f))
* **dashboards:** react-grid-layout + widget schema ([16b1782](https://github.com/NoiXdev/marketix/commit/16b1782b5c48be942ac92ce9e769d576f60014d1))
* **dashboards:** remaining widgets + dispatcher ([10c2267](https://github.com/NoiXdev/marketix/commit/10c22676e6cb601419ad8176492f2e1f9be7cc6b))
* **dashboards:** stateless widget data endpoint ([dd85314](https://github.com/NoiXdev/marketix/commit/dd85314f6d2cca4b3e84666bc01d050691cdccf2))
* **dashboards:** widget data hook, frame, KPI widget ([66019df](https://github.com/NoiXdev/marketix/commit/66019df27cd33f7461aa4ac5e7f1ca20b0056e27))
* **dashboards:** widget type registry + data handlers ([96833e9](https://github.com/NoiXdev/marketix/commit/96833e9cb89176a79aaa56f4e83514ad87410874))
* **map:** require Ctrl/Cmd for wheel-zoom so the page can scroll past it ([2a208ea](https://github.com/NoiXdev/marketix/commit/2a208eadfc9287f7f8cc2608a33b62c66c7c39d7))
* show indicator when a new app version is available ([d3b3a61](https://github.com/NoiXdev/marketix/commit/d3b3a61921ed4d3fd4251ae7cccc98c001509401))


### Bug Fixes

* dashboard manage controller redirect, partial-update, and invariants ([748b782](https://github.com/NoiXdev/marketix/commit/748b782466a52beb207861c0edfde21efb598389))
* **dashboards:** guard useWidgetData retry against stale responses ([4b97387](https://github.com/NoiXdev/marketix/commit/4b9738764378d3e482906bb7115c50aae9dc32d4))
* **dashboards:** make widgets fit their grid cells ([89f4817](https://github.com/NoiXdev/marketix/commit/89f4817b22c5d56c2b4fb0524884236c32a9cedc))
* **dashboards:** persist finite bottom-Y on add, exclude QuickActions links from drag ([fe6ffbd](https://github.com/NoiXdev/marketix/commit/fe6ffbd44af0ed76410b1bae849cc8a7477c8637))
* keep dashboard editing desktop-only, default GeoMap widget title ([3978924](https://github.com/NoiXdev/marketix/commit/3978924e80e7e07743b993b20c78d93b55d8fd4e))

## [2.2.0](https://github.com/NoiXdev/marketix/compare/v2.1.0...v2.2.0) (2026-10-01)


### Features

* **analytics:** icon prefixes for country/platform/referrer breakdowns ([0a157ce](https://github.com/NoiXdev/marketix/commit/0a157ce03d642fe251312ecd33c1ca0ec2520093))
* **analytics:** zoomable country map, added to the analytics page ([3974cf0](https://github.com/NoiXdev/marketix/commit/3974cf0f3658e9d3efae33acec9297420786d569))
* **docs:** add Docs & Help nav group with a Data Privacy page ([0cb4489](https://github.com/NoiXdev/marketix/commit/0cb4489d1a6be71a5850f473824b9ac2e3a71d6f))
* **qrcodes:** per-row download dropdown in the QR list ([f78356d](https://github.com/NoiXdev/marketix/commit/f78356db6081696765cf3fc977c4bc6326eb2c5b))
* **statistics:** theme-aware world map color ramp ([206240e](https://github.com/NoiXdev/marketix/commit/206240e48e61b7e459db5dd39ebae45a5a61ed05))


### Bug Fixes

* **auth:** honor "remember me" on passkey login ([c5dc14e](https://github.com/NoiXdev/marketix/commit/c5dc14e2ff981bf8ca77503dd77360bd0ba69527))
* **charts:** render bars and add a vertical date axis ([4366d1d](https://github.com/NoiXdev/marketix/commit/4366d1dd27997a518c267eb46c4508d5083d8037))
* **deps:** bump league/commonmark to 2.10.3 (GHSA-3q6v-r5mr-hxv8) ([76e0d96](https://github.com/NoiXdev/marketix/commit/76e0d964ca9325f31897f4e7f3c854e4c7be9e73))
* **favicon:** cache on the configured filesystem disk ([0091600](https://github.com/NoiXdev/marketix/commit/0091600ebe46fca83890e184592a46f8395ad98f))

## [2.1.0](https://github.com/NoiXdev/marketix/compare/v2.0.4...v2.1.0) (2026-10-01)


### Features

* **qr:** manage QR style presets per project ([1902270](https://github.com/NoiXdev/marketix/commit/1902270aa3128dfb35f3df86b12db1d52ad5f94a))


### Bug Fixes

* create storage symlink on container start ([9a98980](https://github.com/NoiXdev/marketix/commit/9a989809e5a26435e735f88cccb7dcc8bc98c8ca))

## [2.0.4](https://github.com/NoiXdev/marketix/compare/v2.0.3...v2.0.4) (2026-09-28)


### Bug Fixes

* **release:** pin the announce action to a commit SHA ([e79101d](https://github.com/NoiXdev/marketix/commit/e79101d4f5053e9d99a46976e41abed460600a14))


### Reverts

* **release:** track [@main](https://github.com/main) for the announce action again ([96149bc](https://github.com/NoiXdev/marketix/commit/96149bc9b8a6aff83b1c76c6037fc0dbb9e1d14b))

## [2.0.3](https://github.com/NoiXdev/marketix/compare/v2.0.2...v2.0.3) (2026-09-28)


### Features

* **deps:** upgrade Inertia.js to v3 (client + Laravel adapter) ([c71bb89](https://github.com/NoiXdev/marketix/commit/c71bb895250aab4fac5b10e47b01a1be6a5ee9ca)), closes [#53](https://github.com/NoiXdev/marketix/issues/53) [#53](https://github.com/NoiXdev/marketix/issues/53)
* **release:** announce releases on Discord ([3949985](https://github.com/NoiXdev/marketix/commit/3949985f056cb39dd5d7c7288641b733b982f406))


### Bug Fixes

* **ci:** pin Puppeteer to the lockfile version, ignore ESLint majors ([bb4654f](https://github.com/NoiXdev/marketix/commit/bb4654f5b3b8e7ebc40f3eb5d383403fbe3aae68)), closes [#85](https://github.com/NoiXdev/marketix/issues/85) [#54](https://github.com/NoiXdev/marketix/issues/54) [#83](https://github.com/NoiXdev/marketix/issues/83)
* **docker:** stop serving the apt layer from a stale build cache ([f9d4e97](https://github.com/NoiXdev/marketix/commit/f9d4e9714c45b79fe79ef17f097f96f53061bf1d))
* **inertia:** pin page path to resources/js/Pages for v3 ([90a2e25](https://github.com/NoiXdev/marketix/commit/90a2e2570f8befdeee18a68ccd3e9cd88c955ef6))

## [2.0.2](https://github.com/NoiXdev/marketix/compare/v2.0.1...v2.0.2) (2026-09-11)


### Bug Fixes

* **deps:** patch league/commonmark CVEs and bundle dependabot updates ([d6b4014](https://github.com/NoiXdev/marketix/commit/d6b4014f73e6dad663e14169a7316ee7255b066b)), closes [#74](https://github.com/NoiXdev/marketix/issues/74) [#75](https://github.com/NoiXdev/marketix/issues/75) [#76](https://github.com/NoiXdev/marketix/issues/76) [#77](https://github.com/NoiXdev/marketix/issues/77) [#73](https://github.com/NoiXdev/marketix/issues/73) [#72](https://github.com/NoiXdev/marketix/issues/72) [#63](https://github.com/NoiXdev/marketix/issues/63) [#60](https://github.com/NoiXdev/marketix/issues/60) [#53](https://github.com/NoiXdev/marketix/issues/53) [#54](https://github.com/NoiXdev/marketix/issues/54)
* **geoip:** require MaxMind account ID for GeoLite2 database download ([8e63329](https://github.com/NoiXdev/marketix/commit/8e6332902fa8753c50d262b1f9e0afd3648939e9))

## [2.0.1](https://github.com/NoiXdev/marketix/compare/v2.0.0...v2.0.1) (2026-08-09)


### Bug Fixes

* **docker:** install node + chromium + puppeteer for Browsershot PDF rendering ([4d2c439](https://github.com/NoiXdev/marketix/commit/4d2c4397b360c80afc47d51947e7467ec3af4378))

## [2.0.0](https://github.com/NoiXdev/marketix/compare/v1.3.1...v2.0.0) (2026-08-09)


### Features

* **analytics:** add analytics:prune retention command and daily schedule ([99f2e2e](https://github.com/NoiXdev/marketix/commit/99f2e2eb815b86e99b22ee6d18176cedbb9256ef))
* **analytics:** add AnalyticsAggregator service ([ca4a1c9](https://github.com/NoiXdev/marketix/commit/ca4a1c9b2ce9b0bea2df83078322aadacec66bb5))
* **analytics:** add campaign aggregation (utmBreakdown, utmSourceMedium, campaignShare) ([c5c6783](https://github.com/NoiXdev/marketix/commit/c5c67832e38aae870c20258bfe015581366fee94))
* **analytics:** add campaigns section to the site analytics dashboard ([201eed6](https://github.com/NoiXdev/marketix/commit/201eed68efefb8c06af27f8bf6e01473d2653d66))
* **analytics:** add event property breakdown detail page ([f1d6c8e](https://github.com/NoiXdev/marketix/commit/f1d6c8ee2b0ab5005780c651fdf6ea13935dccf0))
* **analytics:** add EventPropertyAggregator for event prop breakdowns ([940b9fc](https://github.com/NoiXdev/marketix/commit/940b9fcebc4adb43d6b948148f58485bdf687f8b))
* **analytics:** add events and goals sections to the site dashboard ([d9b3afc](https://github.com/NoiXdev/marketix/commit/d9b3afca13eee85ec36e6d71b947b17440ebc5c6))
* **analytics:** add events table, model, factory ([494366d](https://github.com/NoiXdev/marketix/commit/494366dfc1fbfbdf4d4ed38bc51018add27ce140))
* **analytics:** add GoalAggregator (top events, conversions, by-campaign) + totalSessions ([0ef2726](https://github.com/NoiXdev/marketix/commit/0ef2726239a454a149a168a66819d5848b2a9964))
* **analytics:** add GoalType enum, goals table, model, factory ([a9871a7](https://github.com/NoiXdev/marketix/commit/a9871a74806cb2bb4046c439cc661e53d15de97a))
* **analytics:** add per-site analytics dashboard ([023d6c9](https://github.com/NoiXdev/marketix/commit/023d6c9c130d63ff5bcf7b1140d07d9fdcd77714))
* **analytics:** add per-site Goals CRUD ([28fd2e3](https://github.com/NoiXdev/marketix/commit/28fd2e3a9003ea50b8276b37047a772ae502ba32))
* **analytics:** add public ingestion endpoints (config + event) with CORS ([028cf8a](https://github.com/NoiXdev/marketix/commit/028cf8a5e6a027292aa94126c88b7847dbe843ba))
* **analytics:** add RecordPageViewJob with session windowing and UserAgent::device ([f01e1c3](https://github.com/NoiXdev/marketix/commit/f01e1c316602a462954c0f4d6005daef7be2c405))
* **analytics:** add self-contained mx.js tracking snippet ([da45b7d](https://github.com/NoiXdev/marketix/commit/da45b7d3fa7da3ced704d3ccd263e8677e4228b8))
* **analytics:** add Site CRUD (controller, routes, React pages) ([912c530](https://github.com/NoiXdev/marketix/commit/912c530e55e58742c666f812ad6cc8ad36c329c4))
* **analytics:** add Site model, migration, factory and retention config ([5931343](https://github.com/NoiXdev/marketix/commit/59313439123bb4047a4e87db13330858cda441a4))
* **analytics:** add TrackingMode and ConsentMode enums ([8edeec5](https://github.com/NoiXdev/marketix/commit/8edeec56d61225d7adb18a3a06377070bf60a236))
* **analytics:** add utm_* columns to visits and page_views ([95a1640](https://github.com/NoiXdev/marketix/commit/95a1640f98dd87461c75718f59f06eda23b73bac))
* **analytics:** add Visit and PageView models, migrations, factories ([5f7caa7](https://github.com/NoiXdev/marketix/commit/5f7caa7c6508a8a34ea2e0974b3987608a94bad8))
* **analytics:** capture utm params (snippet + ingestion + first-touch/per-view storage) ([95ff96f](https://github.com/NoiXdev/marketix/commit/95ff96ff738eead9413e0133a360d8f04ca7e48c))
* **analytics:** custom event capture (marketix() API + event ingestion + RecordEventJob) ([a34173f](https://github.com/NoiXdev/marketix/commit/a34173f9f3685778e9cc6593ebdd95f33e3e4259))
* **analytics:** hide own_banner consent mode until v1.1 ([b506601](https://github.com/NoiXdev/marketix/commit/b5066019cd4a8a71560cf916d2ea03c5ab6d9aac))
* **analytics:** prune events with the analytics retention command ([abf291d](https://github.com/NoiXdev/marketix/commit/abf291d7110a06191bad41df45685734eb205a9b))
* **auth:** API token management endpoints (create/revoke) ([6da5e5b](https://github.com/NoiXdev/marketix/commit/6da5e5bc43399c2040c03df73c1c9501a1333fa1))
* **auth:** API tokens section in profile (create/copy-once/revoke) + i18n ([54b650a](https://github.com/NoiXdev/marketix/commit/54b650a613da1e18543a25f429c471e92489eb7d))
* **auth:** enable Sanctum personal access tokens (ULID-aware) ([eb10cc1](https://github.com/NoiXdev/marketix/commit/eb10cc11e9d6f843ff425edf41d8e86d8fd76f41))
* **dashboard:** overview props (KPIs+deltas, top links, geo, activity) + StatisticsAggregator::topLinks ([94c19d5](https://github.com/NoiXdev/marketix/commit/94c19d5f70c44900002779516d63b963393e5ddb))
* **dashboard:** rebuild UI (KPI tiles, chart, top links, geo, activity, quick actions) on tokens ([a087256](https://github.com/NoiXdev/marketix/commit/a087256a6e9c76319fda353778ec43671d202c60))
* **i18n:** add admin catalog + common.roles (de/en/fr/nl) ([0b59abb](https://github.com/NoiXdev/marketix/commit/0b59abb236bfcceb2165ea7289796ae9d23421c7))
* **i18n:** add analytics catalog (sites/goals/dashboard/events, de/en/fr/nl) ([9561a30](https://github.com/NoiXdev/marketix/commit/9561a3035760669e1b35edf30907183e586d183c))
* **i18n:** add domains.form.* + pixels.form.* (de/en/fr/nl) ([1bfcad7](https://github.com/NoiXdev/marketix/commit/1bfcad7e9f2cc21dffa557f1c58858a8d5f04ae3))
* **i18n:** add domains/qrcodes/pixels catalogs (de/en/fr/nl) ([220c942](https://github.com/NoiXdev/marketix/commit/220c9428fc001944e65a5b46beaadceeee25e3c0))
* **i18n:** add qr.editor.* + qr.style.* chrome keys (de/en/fr/nl) ([c3ca1f7](https://github.com/NoiXdev/marketix/commit/c3ca1f72f38df50c303cdf117b2df09a53519a55))
* **i18n:** add statistics catalog (de/en/fr/nl) ([487d3d5](https://github.com/NoiXdev/marketix/commit/487d3d5b6380b331103631c7b458f295d9a752de))
* **i18n:** add team catalog + auth/activity/profile chrome keys (de/en/fr/nl) ([9a137a2](https://github.com/NoiXdev/marketix/commit/9a137a2d3df3807bb5ea4c3b93a58f424d660ace))
* **i18n:** extend qr catalog for new styling engine (de/en/fr/nl) ([a5eba55](https://github.com/NoiXdev/marketix/commit/a5eba5505bb0ed88be0b65e01d984a2f375aa81c))
* **i18n:** reports catalog + nav label (de/en/fr/nl) ([8022468](https://github.com/NoiXdev/marketix/commit/8022468bc7fb6b55fcf74be1192250d68d0c08d2))
* **mcp:** create tools (create_link, create_qr_code) via shared actions ([bee1d76](https://github.com/NoiXdev/marketix/commit/bee1d764444fad844a94f1992e5c5b2f5acc1b7c))
* **mcp:** install laravel/mcp, MarketixServer + sanctum-guarded route + project resolver ([367b3b7](https://github.com/NoiXdev/marketix/commit/367b3b74b1a48097c51cd2c557b0de6489f8bb3c))
* **mcp:** read tools (projects, links, domains, qr codes, link stats) ([9caa873](https://github.com/NoiXdev/marketix/commit/9caa873cf0752622b0e0ce1519957da8b9d6ad6a))
* **mcp:** show full MCP endpoint URL + copyable client config in API tokens section ([c020570](https://github.com/NoiXdev/marketix/commit/c0205705df40b0fac9a9f10177e691a66f8f12b7))
* **qr:** extend QrStyle schema for parametric engine (additive) ([58fca2d](https://github.com/NoiXdev/marketix/commit/58fca2d21b6948243bab58f36416bcee995dd732))
* **qr:** grouped style form with rounding/gradient/frame controls + scannability ([f8595c9](https://github.com/NoiXdev/marketix/commit/f8595c914f94b14990ed1b64814ebabededd5d71))
* **qr:** matrix + neighbor-aware shape geometry with unit tests ([7ae2719](https://github.com/NoiXdev/marketix/commit/7ae2719e0fcca9e257b926e4cfaa17349f4a0658))
* **qr:** project brand templates panel (save/apply/delete) ([18c9793](https://github.com/NoiXdev/marketix/commit/18c97933112308f072677932fa026feeeae9c53b))
* **qr:** project-scoped brand templates (table, model, CRUD, tests) ([deb940b](https://github.com/NoiXdev/marketix/commit/deb940b0eadd33d21f5b7c08fddabcbd770846bb))
* **qr:** render preview via owned SVG engine; add SVG/PNG/PDF download ([60e2b5b](https://github.com/NoiXdev/marketix/commit/60e2b5b23ac757ef46950389a865ebbfd6eb4d14))
* **qr:** scannability heuristics (contrast, logo-vs-ECC, quiet zone) ([51026d2](https://github.com/NoiXdev/marketix/commit/51026d250cb993f3049b3c151980a454b9013264))
* **qr:** SVG render pipeline (gradients, logo, frames) + export helpers ([c34ce04](https://github.com/NoiXdev/marketix/commit/c34ce04dd2d28738dd7bd19da7174b9b732f9b0a))
* **qr:** validate new style fields + one-time style migration to v2 schema ([cebe724](https://github.com/NoiXdev/marketix/commit/cebe724774cec49ace3282b0d94240eb92686ab3))
* **reports:** pure NextRunCalculator + PeriodResolver with unit tests ([dc05904](https://github.com/NoiXdev/marketix/commit/dc05904caab1f882fe7f890b5fb3824fca7c57a6))
* **reports:** reports UI (index/create/edit) + sidebar entry ([aa766d7](https://github.com/NoiXdev/marketix/commit/aa766d7c20c35577966597305d771cf9c85ebac1))
* **reports:** reports:dispatch-due command + hourly schedule ([017234e](https://github.com/NoiXdev/marketix/commit/017234e6a8b739f071603b3102a4b6651c99a6b0))
* **reports:** ReportType contract + registry + 3 implementations ([07f539d](https://github.com/NoiXdev/marketix/commit/07f539d28fed6cba53a531ae324794444ccb8935))
* **reports:** scheduled report CRUD + toggle + send-now endpoints ([3dffb85](https://github.com/NoiXdev/marketix/commit/3dffb8581f4e6d3bf9a796544366c5a4a4a5a293))
* **reports:** scheduled_reports table + model + config ([428de67](https://github.com/NoiXdev/marketix/commit/428de67e7113784d0d5697910475e094d7c4cc4c))
* **reports:** ScheduledReportMail + SendScheduledReport job (spatie PDF + CSV) ([6af93e7](https://github.com/NoiXdev/marketix/commit/6af93e79edaf6a2d1ae3dad68445204cf128241f))
* **reports:** site PDF template + email-safe report templates ([3b1722a](https://github.com/NoiXdev/marketix/commit/3b1722a7c87943513bfc0f86a0514ec151bfd68a))
* **ui:** add form kit (FormSection/ErrorSummary/BackLink) + Button loading prop ([cd215e7](https://github.com/NoiXdev/marketix/commit/cd215e7f78ba1234f0aa5d50e8dac2a20d10b086))
* **ui:** add LinkButton (href-capable Button); share buttonClasses helper ([695c2c2](https://github.com/NoiXdev/marketix/commit/695c2c244994fbc526a2401e54dab09ff910bc92))
* **ui:** add list-page kit (PageHeader/EmptyState/Flash/TableCard/IconButton/RowActions); token rowLink ([cca8166](https://github.com/NoiXdev/marketix/commit/cca8166296dbac49b9989524f2f9a91a1ab78544))
* **ui:** add navCounts shared prop + nav-group/docs i18n keys ([5d7cad8](https://github.com/NoiXdev/marketix/commit/5d7cad8d48481712c12a726c4a6a79348d2453bc))
* **ui:** add semantic design tokens (teal, calm-neutral) to app.css ([724d529](https://github.com/NoiXdev/marketix/commit/724d5294a6d8b921c04b851e93b91ad5baf16b24))
* **ui:** add super-admin-only 'Admin docs' item to user menu ([ca14154](https://github.com/NoiXdev/marketix/commit/ca14154f8aab3c04e8e396488d58ffc34282405c))
* **ui:** add token-based UI component kit (Button/Input/Select/Checkbox/Field/Badge/StatusPill/Card) ([d7b924a](https://github.com/NoiXdev/marketix/commit/d7b924a807b6e35b51aa53af1bd1039ed028966f))
* **ui:** add tokenized Pagination component ([135870e](https://github.com/NoiXdev/marketix/commit/135870e69f25e4b09324baa320c8ab79f5b30aa1))
* **ui:** add Topbar (language/theme/user) and restructure AppLayout ([c5e4f43](https://github.com/NoiXdev/marketix/commit/c5e4f43a2a6af78a150698fe56fd21d6450911e3))
* **ui:** align Admin shell with tenant layout (Topbar + collapsible grouped sidebar) ([31b533d](https://github.com/NoiXdev/marketix/commit/31b533d09fc9dc52aadc41c6a2ec1ba5a826c671))
* **ui:** KpiTile accepts string values; add Analytics RangeTabs ([1b335af](https://github.com/NoiXdev/marketix/commit/1b335af701f5af43a1f4455eb8d915b9dd9bdba1))
* **ui:** re-skin app shell (AppLayout + Sidebar) on design tokens ([c9bd6f7](https://github.com/NoiXdev/marketix/commit/c9bd6f7bf2faf795e1ea40485952eb7f422b422e))
* **ui:** rebuild Activity/Index + ChooseProject on tokens/kit; localize (de/en/fr/nl) ([16fdf5f](https://github.com/NoiXdev/marketix/commit/16fdf5fccc44bfd2e441c3ed259afbb4d64f2aa0))
* **ui:** rebuild Admin list pages on tokens/kit; localize; shared Pagination ([2db12b2](https://github.com/NoiXdev/marketix/commit/2db12b268a9c86bd9712a12c1c60060ac494827b))
* **ui:** rebuild Admin Projects/Users forms on tokens/kit; localize; member tables + empty states ([380fc22](https://github.com/NoiXdev/marketix/commit/380fc22f8217a008a9a4a5c336532e6074a873db))
* **ui:** rebuild Admin settings forms (Branding/Mailer/Storage) on tokens/kit; localize ([47350ab](https://github.com/NoiXdev/marketix/commit/47350ab1e2e30a9a494f43419502eeb6ca91cf84))
* **ui:** rebuild Admin shell (AdminSidebar/AdminLayout) on tokens; localize nav ([9323cbe](https://github.com/NoiXdev/marketix/commit/9323cbe707c73aea285913b22678b0c62e18c003))
* **ui:** rebuild Analytics dashboard + EventDetail on tokens/kit/widgets; localize ([7fc3037](https://github.com/NoiXdev/marketix/commit/7fc3037bf1cb9c2bc9ab8b6f8007657d50795465))
* **ui:** rebuild Auth pages on tokens/kit; localize (invitation/force-change/2FA-challenge) ([12069f0](https://github.com/NoiXdev/marketix/commit/12069f08961d3e57e16878b36431946458339e3b))
* **ui:** rebuild Domains + Pixels index on tokens/kit; localize; dark-safe provider badges ([eadcb44](https://github.com/NoiXdev/marketix/commit/eadcb448ec6007b56a3f6acb13c3b7c7417960df))
* **ui:** rebuild Domains create/edit forms on tokens/form-kit; localize ([2921d81](https://github.com/NoiXdev/marketix/commit/2921d8159cdceb77c91c6b0f70f60cdc9c26eedc))
* **ui:** rebuild Goals (index+forms) on tokens/kit; localize ([4dbc34f](https://github.com/NoiXdev/marketix/commit/4dbc34f7303ca7a6ad1d20572619892c41a4fefa))
* **ui:** rebuild GuestLayout + Login on design tokens and UI kit ([bc71b0b](https://github.com/NoiXdev/marketix/commit/bc71b0b8e8611d45fac04897fb5fa981090ba55c))
* **ui:** rebuild Links + QR-Codes index on tokens/kit; localize QR-Codes ([f6a0dd7](https://github.com/NoiXdev/marketix/commit/f6a0dd7d7dd67089d45b1170cde075aeca53ee85))
* **ui:** rebuild Links create/edit forms on tokens/form-kit ([b41dd17](https://github.com/NoiXdev/marketix/commit/b41dd17b0b0621f09366874c2827a951f9bb3e46))
* **ui:** rebuild Links/Show stats page on dashboard widgets + tokens ([683735a](https://github.com/NoiXdev/marketix/commit/683735a0964789004c97aa5b6a0ec31e5868777f))
* **ui:** rebuild Pixels create/edit forms on tokens/form-kit; localize ([a58df0a](https://github.com/NoiXdev/marketix/commit/a58df0a50ad91b94cc3a05c287293fb0a86da97d))
* **ui:** rebuild Profile (edit + 2FA + passkeys + layout) on tokens/kit; localize ([3a06215](https://github.com/NoiXdev/marketix/commit/3a0621506a71f1f94b8373d9810554e7f4a8e22b))
* **ui:** rebuild QrEditor + QR create/edit on tokens/kit; localize chrome ([c16c72b](https://github.com/NoiXdev/marketix/commit/c16c72bfc424d9364f46333ad1c6558397732fa4))
* **ui:** rebuild QrStyleForm + QrPreview on tokens; localize chrome ([100836f](https://github.com/NoiXdev/marketix/commit/100836fb40fda82f2aa654a147956d1da357ad88))
* **ui:** rebuild Sidebar (grouped nav, collapsible rail, project chip); drop SidebarBottom ([55610f2](https://github.com/NoiXdev/marketix/commit/55610f2b9b5fd696313d79ad9fde1d14f9b06392))
* **ui:** rebuild Sites (index+forms) on tokens/kit; localize; snippet copy button ([f5cd50f](https://github.com/NoiXdev/marketix/commit/f5cd50fa686858870e816fcd8fe059918cc20e1b))
* **ui:** rebuild Statistics page on dashboard widgets + tokens; localize ([6d04d20](https://github.com/NoiXdev/marketix/commit/6d04d203cd2226edf7350a717d2e365d134546fe))
* **ui:** rebuild Team page on tokens/kit; localize ([e49ab42](https://github.com/NoiXdev/marketix/commit/e49ab42ab1e527edb54f6cfd2a210cb6e91e4957))
* **ui:** token-migrate QrContentForm + QrVersionsPanel ([aa5432e](https://github.com/NoiXdev/marketix/commit/aa5432e7a6ef413e684d335e87c00cae75bae602))
* **ui:** tokenize Brand defaults + ActivityFeed + ActivityHistory; localize ([967fa90](https://github.com/NoiXdev/marketix/commit/967fa90e450c992060077b8d542d86bbb8bd5663))


### Bug Fixes

* **a11y:** Button aria-busy, Field aria-invalid/describedby, restore chart bar title tooltips ([636ac12](https://github.com/NoiXdev/marketix/commit/636ac127c06e34a7276b49d9d526fb6cfd6ab15d))
* **a11y:** surface API token create-form validation errors ([541da84](https://github.com/NoiXdev/marketix/commit/541da8480d21d38011da821b140b333cad2339d0))
* **analytics:** add goal_* i18n keys (GoalType labels + flash) for all locales ([7b97f62](https://github.com/NoiXdev/marketix/commit/7b97f623b808eb21529ff4aba26bc4c2566f7c9e))
* **analytics:** address final-review findings (i18n labels, sidebar nav, consent contract, retention field, config cache, cookie Secure) ([3bcbf0c](https://github.com/NoiXdev/marketix/commit/3bcbf0c1e2c79891db52c8ec3292b743f84604d6))
* **analytics:** make cross-origin ingestion work (CORS credentials + CSRF) ([6fc9001](https://github.com/NoiXdev/marketix/commit/6fc9001c2adb8e4d58a6cdc0dfe9fafd6a0c2d09))
* **analytics:** normalize empty-string utm values to null at ingestion ([9d89647](https://github.com/NoiXdev/marketix/commit/9d89647ba22f8539c0bd1616c8ba470c4e830cfd))
* **analytics:** replay consent-pending events + no-op own_banner in event snippet ([2b99a1c](https://github.com/NoiXdev/marketix/commit/2b99a1c6f24d8655d7c9354e6df0c0ec17c254b8))
* **dashboard:** localize activity timestamps, range labels, show new-links delta ([d59f1db](https://github.com/NoiXdev/marketix/commit/d59f1db415480f5b0f35edf3cbaf13ed8da21618))
* **dashboard:** localize remaining 'unique' legend/tooltip literals ([e7bd13e](https://github.com/NoiXdev/marketix/commit/e7bd13e8f5873948e8632e0abcd50a5782320a93))
* **dashboard:** restyle ReportDownloadButton on tokens, close dropdown on outside-click/Escape, localize ([6167aad](https://github.com/NoiXdev/marketix/commit/6167aad66d9c13c4a913be207afeb2ebc2caaef2))
* **i18n,a11y:** localize ActivityFeed subject line + empty state, wire Team invite Field label/error ([53b162f](https://github.com/NoiXdev/marketix/commit/53b162f0c2de31465e1ebfd5dd16aff9616b3b5b))
* **i18n:** dedicated back + snippet-copy labels for Sites ([88bd438](https://github.com/NoiXdev/marketix/commit/88bd438fcd700b1cf40f1721873bc6ebb4afebec))
* **i18n:** drop literal arrow from analytics back labels (BackLink adds its own) ([5dedd5e](https://github.com/NoiXdev/marketix/commit/5dedd5e4e64e0475a83a15ece751813a4a3d0f67))
* **i18n:** localize admin member-table Role column header ([e359147](https://github.com/NoiXdev/marketix/commit/e3591479c41c3a08560194cedc53cb7bcdf95518))
* **mcp:** reuse StatisticsAggregator breakdowns for get_link_stats device metric ([eced859](https://github.com/NoiXdev/marketix/commit/eced859bd5df7a54bf79cc5bcae45dfa42fd0e3b))
* **qr:** cap preview size, null-safe SVG escaping, roomier logo margin, v2 default style ([f4237c3](https://github.com/NoiXdev/marketix/commit/f4237c33943d68bd001361ad9e4650331909f8d8))
* **qr:** harden edit hydration, cap frame text, localize logo alt, drop dead import ([8a819ce](https://github.com/NoiXdev/marketix/commit/8a819cef6781ac5d3da1b0d6096e2c0b8a563689))
* **qr:** surface success/error status on template save/apply/delete ([ce6f465](https://github.com/NoiXdev/marketix/commit/ce6f4651c452a616756854eae04b546f79b17ba7))
* **reports:** avoid chunk-over-mutated-column bug in dispatch-due ([463d930](https://github.com/NoiXdev/marketix/commit/463d930c7214a2f28f5324efffb6235066befa6b))
* **reports:** distinct active/inactive labels, a11y toggle, own error-summary key ([f3e6e26](https://github.com/NoiXdev/marketix/commit/f3e6e26150858bc7bf23f3f9e722d7a3a04e2977))
* **reports:** guard soft-deleted projects in dispatch/job; localize flashes ([f646590](https://github.com/NoiXdev/marketix/commit/f646590774de72ca68b495c2d38e28e1e6e91bd1))
* **reports:** PeriodResolver previous_month overflow on days 29-31 ([c9482fc](https://github.com/NoiXdev/marketix/commit/c9482fc57378b62d656b71f03959537befe435fa))
* **security:** bump guzzle+commonmark past CVEs; trivyignore base-image frankenphp CVEs ([29909a2](https://github.com/NoiXdev/marketix/commit/29909a24e0a25b5dda8cdfaf98b41dc400fe1c6d))
* **ui:** anchor user menu right, close on outside-click/Escape, honor reduced-motion + focus tooltips ([da6f454](https://github.com/NoiXdev/marketix/commit/da6f4540112e6abfd23858667ea353c95f929dd3))
* **ui:** Button size prop + default type=button; restore edit page titles ([232621b](https://github.com/NoiXdev/marketix/commit/232621b4b52e3777dbdc3743fd286c342698b72d))
* **ui:** evaluate navCounts lazily so it populates after ProjectBindingMiddleware ([896a3ce](https://github.com/NoiXdev/marketix/commit/896a3ceb65a13e4e574ddcfdd41b35c494406a90))
* **ui:** teal checkbox under forms plugin + accent focus rings on shell nav ([439f61b](https://github.com/NoiXdev/marketix/commit/439f61b0b9023f250352c0088d682334b943aed8))
* **ui:** tokenize WorldMap (surface bg, teal choropleth ramp, token tooltip/stroke) ([5d89aff](https://github.com/NoiXdev/marketix/commit/5d89aff51f4260e56869f47d5caa4a38c763d835))

## [1.3.1](https://github.com/NoiXdev/marketix/compare/v1.3.0...v1.3.1) (2026-08-04)


### Features

* add breakdownByCountryCode aggregation ([4c100d4](https://github.com/NoiXdev/marketix/commit/4c100d4f9e38d6821fd06492c5c0c5a2f0d12105))
* add country_code column to statistics ([8c5807a](https://github.com/NoiXdev/marketix/commit/8c5807a70784497d7f77cbdb7749a143f07a3932))
* add CountryCodes name-to-alpha2 resolver ([d2198af](https://github.com/NoiXdev/marketix/commit/d2198af891dc5710165792fbcc7c4efeb0a9b657))
* add CrawlerDetector wrapper over jaybizzle/crawler-detect ([bfb6166](https://github.com/NoiXdev/marketix/commit/bfb61667c172d5cc3f2f05252ffaa6cc0b01267b))
* add is_bot column to statistics ([8be1eb7](https://github.com/NoiXdev/marketix/commit/8be1eb71406b114c257759f32a746e54fcb365d8))
* add statistics:backfill-country-codes command ([ec40e98](https://github.com/NoiXdev/marketix/commit/ec40e9856909b69b4c37b50952f9c2e3a3150167))
* add VisitorHash helper with rotating daily salt ([57c2ea4](https://github.com/NoiXdev/marketix/commit/57c2ea4754bcb61012e6b90aae5a766fdf850d1d))
* add WorldMap choropleth component ([070ffb5](https://github.com/NoiXdev/marketix/commit/070ffb5173c7e42aea22fdb1bbdf1623b0236535))
* count unique clicks by visitor_hash ([bdf8214](https://github.com/NoiXdev/marketix/commit/bdf82149ae2450e17b2e86a3c1cb9067c23789e7))
* cover common country-name aliases in backfill resolver ([05dd076](https://github.com/NoiXdev/marketix/commit/05dd07698d29ab1873f17bb0ebf21e1b3b63de29))
* exclude bot clicks from all statistics reads ([a251286](https://github.com/NoiXdev/marketix/commit/a2512869fe7c29d9040ad7e67d775d0174da8890))
* expose clicksByCountry prop on statistics pages ([344547f](https://github.com/NoiXdev/marketix/commit/344547fc92dc88e901b1348a53980d63eec36014))
* flag bot clicks and exclude them from click counters ([0844b41](https://github.com/NoiXdev/marketix/commit/0844b41ecf4bb739f1e61e3234c47c07a2828ce3))
* hash visitor IP before dispatch so raw IP never reaches the queue ([9b3d1d2](https://github.com/NoiXdev/marketix/commit/9b3d1d23cc55723b860930174bbaa151446d50f0))
* persist country_code when recording clicks ([5e55f58](https://github.com/NoiXdev/marketix/commit/5e55f580aa07def715f5c54abb8e6267d79db05a))
* prune statistics older than configurable retention (default 12mo) ([bf56ced](https://github.com/NoiXdev/marketix/commit/bf56ced525fddaf2abd9615419a892f7efdd6622))
* record visitor_hash with same-day unique de-dup ([474ffe5](https://github.com/NoiXdev/marketix/commit/474ffe56d0d252d5b99ea3635fd8bdd28916513e))
* render clicks-by-country map on statistics pages ([224053b](https://github.com/NoiXdev/marketix/commit/224053b215df0b628460ab0db86df382a42fbed6))
* replace statistics.ip column with indexed visitor_hash ([b1b35da](https://github.com/NoiXdev/marketix/commit/b1b35da64356542ac31210a4848edf49820543e9))


### Bug Fixes

* use compound visitor_hash index and restore down() symmetry ([55ec60f](https://github.com/NoiXdev/marketix/commit/55ec60f4604ecf42e3d117b403764640a65a924b))
* use deprecated-code denylist for canonical country codes ([9fa5779](https://github.com/NoiXdev/marketix/commit/9fa57794b255d48f49dc8ee359bf970a6b24840c))


### Performance Improvements

* index statistics.created_at for the prune range scan ([de7f6c5](https://github.com/NoiXdev/marketix/commit/de7f6c585d4a257ede09eee8f91de8ba92e10189)), closes [#56](https://github.com/NoiXdev/marketix/issues/56)

## [1.3.0](https://github.com/NoiXdev/marketix/compare/v1.2.0...v1.3.0) (2026-06-24)


### Features

* add documentation link to sidebar ([fe289fe](https://github.com/NoiXdev/marketix/commit/fe289fedc8cc18899307a12ae611b6156d8c6739))
* addjust sidebar bottom ([14604dc](https://github.com/NoiXdev/marketix/commit/14604dcc5dbd638bce602c0e267cf08c7d9f4e4b))

## [1.2.0](https://github.com/NoiXdev/marketix/compare/v1.1.1...v1.2.0) (2026-06-21)


### Features

* add admin branding settings page and nav ([90a56c3](https://github.com/NoiXdev/marketix/commit/90a56c32cf463c14d526295a9737172a62489c1f))
* add admin storage settings page and nav ([14cbcb6](https://github.com/NoiXdev/marketix/commit/14cbcb62a72deb1080eddeb76ed24361c647d463))
* add branding settings controller, request and routes ([152db41](https://github.com/NoiXdev/marketix/commit/152db41aff02f2f60b2355ff948986ea8c03b89b))
* add BrandingSettings with image-url accessors ([1595953](https://github.com/NoiXdev/marketix/commit/159595313c52019efe27b9f983d32f45a02e31fc))
* add ChooseProject page with search and role badges ([d52dfd0](https://github.com/NoiXdev/marketix/commit/d52dfd0b1b2c96c0c6226ce8430e33e18c1d6d0c))
* add project chooser controller and /projects route ([989ccad](https://github.com/NoiXdev/marketix/commit/989ccadbf8c1f87078ab91301a899f498a2d5bcb))
* add rowLink helper for clickable table rows ([312ad52](https://github.com/NoiXdev/marketix/commit/312ad5266bb57539d64da99a9ca536402236074b))
* add storage settings controller, request and routes ([cd274d0](https://github.com/NoiXdev/marketix/commit/cd274d0f361b86c36b0494b456df4c69fa49158e))
* add StorageSettings with encrypted s3 secret ([e174e5b](https://github.com/NoiXdev/marketix/commit/e174e5b01fae2d9568243f48e7b104f1658f6d5b))
* add test geo ip lookup command ([2540a45](https://github.com/NoiXdev/marketix/commit/2540a4500b42d1a1673352a6baf3d5a954f2e459))
* apply branding to app name, head title and favicon ([5aeee06](https://github.com/NoiXdev/marketix/commit/5aeee0642d736faf2390d949d66a4190c42458ae))
* apply branding to emails and PDF report cover ([fd2e34f](https://github.com/NoiXdev/marketix/commit/fd2e34fc5147e855a2cc34c7cdc539b7c48b23e8))
* apply storage settings to filesystem config at runtime ([033ef5e](https://github.com/NoiXdev/marketix/commit/033ef5e60a70a27e483498b9a192fac19f21bb53))
* clickable rows on admin users and projects tables ([75df60b](https://github.com/NoiXdev/marketix/commit/75df60b11334c4c28bf5032e7fb79c19c71b7fe8))
* clickable rows on domains, qr codes, and pixels tables ([16120ef](https://github.com/NoiXdev/marketix/commit/16120efbd70b569eb761328347a306e6ef93bf57))
* clickable rows on links table ([1917861](https://github.com/NoiXdev/marketix/commit/1917861529a3d99f57438ca26b22281cf55da31c))
* clickable rows on statistics top-links table ([1222cd0](https://github.com/NoiXdev/marketix/commit/1222cd0c54a34ec2b09c8efaf39ac15a78c80f56))
* dispatch root route to project chooser based on project count ([9aac0f3](https://github.com/NoiXdev/marketix/commit/9aac0f320084efeddf0fbea8b421726631534b8f))
* **i18n:** add users.locale and HasLocalePreference ([9412035](https://github.com/NoiXdev/marketix/commit/94120351d942e816c70ba2a0bb288d71462dca47))
* **i18n:** frontend translate() hook with vitest ([c15b2c3](https://github.com/NoiXdev/marketix/commit/c15b2c31ae56ac679d2444502e4335a1d170bf8b))
* **i18n:** locale switch endpoint ([de521b8](https://github.com/NoiXdev/marketix/commit/de521b8b5520af480594d103fd079768520aeb61))
* **i18n:** LocaleSwitcher in sidebar and guest layout ([bcda083](https://github.com/NoiXdev/marketix/commit/bcda0835816d54b0844ff51454bd6e5f714d8a43))
* **i18n:** localized password-reset email ([bf037bd](https://github.com/NoiXdev/marketix/commit/bf037bdf03340020d435b10153e5f86c0e7521ba))
* **i18n:** resolve request locale via SetLocaleMiddleware ([1802f97](https://github.com/NoiXdev/marketix/commit/1802f973f15ae96fda5d3a3c0dc72541fead66ea))
* **i18n:** supported-locales config and helper ([38dbfa1](https://github.com/NoiXdev/marketix/commit/38dbfa13eef7ba7a498ed6eb08ad96de5cbc1ba6))
* **i18n:** translate auth pages ([083c8fa](https://github.com/NoiXdev/marketix/commit/083c8fac048d49cd356c9369ff99f706cbd676ca))
* **i18n:** translate links feature area ([fd56a5b](https://github.com/NoiXdev/marketix/commit/fd56a5bf66b99a8acb354b16f06c1ef9d70ae5be))
* **i18n:** translate profile pages ([4e42e9b](https://github.com/NoiXdev/marketix/commit/4e42e9bb3772641f9a984b028cf58d1b2e3cf058))
* **i18n:** translate sidebar and user menu chrome ([ff6127d](https://github.com/NoiXdev/marketix/commit/ff6127d40448cc44fd38f7771c5ec26401dd9b31))
* **i18n:** validation catalogs and Inertia translation sharing ([eaac6e7](https://github.com/NoiXdev/marketix/commit/eaac6e75f40275a63bbef7f8b63386cec1ef9b68))
* **links:** add reset-stats endpoint ([cacce9b](https://github.com/NoiXdev/marketix/commit/cacce9b9226589e7659c88c71dce796305f45002))
* **links:** reset-stats button with typed confirmation on stats page ([1480d06](https://github.com/NoiXdev/marketix/commit/1480d0666ae8ca8d6c0343cef7c9108260ea8adb))
* **qr:** add confirmAction and isRiskyEdit helpers ([4aca295](https://github.com/NoiXdev/marketix/commit/4aca2957da20ddb6cd32de68b65602a2efab8a8a))
* **qr:** add qr_code_versions table, model and relation ([5be53ad](https://github.com/NoiXdev/marketix/commit/5be53ad3e028ece8099a82d91527a7975e6b487a))
* **qr:** allow static (untracked) QR for every redirect type ([7d45a2f](https://github.com/NoiXdev/marketix/commit/7d45a2fbbb7f0aeb1af4b3436d1b394ce18304f6))
* **qr:** collapsible advanced link settings in the QR builder ([85e52f4](https://github.com/NoiXdev/marketix/commit/85e52f4aa4498d220a7e3bab9de51e6a1c1f25d3))
* **qr:** confirm risky edits and show version history on the edit page ([9497891](https://github.com/NoiXdev/marketix/commit/9497891d6837215728126dc007e075e6f5e95754))
* **qr:** drag-and-drop vCard import in the QR content form ([5a5e473](https://github.com/NoiXdev/marketix/commit/5a5e47394dc88c5fb4f89742765b92c5904c4fc2))
* **qr:** emit and accept preserved vCard extras on the backend ([738e69c](https://github.com/NoiXdev/marketix/commit/738e69c326e274d2a21d3c3432e9ace87f9e70ac))
* **qr:** hand-rolled vCard parser and merge/summary helpers ([ee4e4af](https://github.com/NoiXdev/marketix/commit/ee4e4aff36c869d6051ed85fea9c0522cdd84c92))
* **qr:** i18n strings for edit confirmation and version history ([081279c](https://github.com/NoiXdev/marketix/commit/081279c628e09d342c2de79cc84993f3ca519ed6))
* **qr:** i18n strings for vCard file import ([c1d6002](https://github.com/NoiXdev/marketix/commit/c1d60024ef34876bfa8e908ea505c681a6e5e6a5))
* **qr:** include preserved vCard extras in buildVCard output ([9c19918](https://github.com/NoiXdev/marketix/commit/9c1991813156174ecdd38e9ec3e698654f6013ce))
* **qr:** pass backing-link settings and pixels to the QR builder ([4aa3bc6](https://github.com/NoiXdev/marketix/commit/4aa3bc63509a6b5f47ec592f327e0763fd8a92ae))
* **qr:** persist link targeting/settings on the backing short link ([61f3b7c](https://github.com/NoiXdev/marketix/commit/61f3b7cc9ddf93eaf6ba3d14ecde763e7e57c06a))
* **qr:** restore a previous QR version (non-destructive) ([eebb858](https://github.com/NoiXdev/marketix/commit/eebb8587fef8bc8b227fcc6f55a630196c206fdf))
* **qr:** snapshot a version on create and update ([27803cc](https://github.com/NoiXdev/marketix/commit/27803cccae8c1c43f95bfaf5f30d34cdb0cfbc20))
* **qr:** validate link targeting settings on dynamic QR requests ([ac14a98](https://github.com/NoiXdev/marketix/commit/ac14a98842f8669d0f121aa4533fd4c7f7c52ab4))
* **qr:** version history panel with restore ([2dbe906](https://github.com/NoiXdev/marketix/commit/2dbe906e598182133651844de9f9e79b10e6fd45))
* render brand via shared Brand component across UI ([dd6275f](https://github.com/NoiXdev/marketix/commit/dd6275fb4e29399d1094846008a37e633d435759))
* share branding props to all Inertia pages ([70501af](https://github.com/NoiXdev/marketix/commit/70501af17ff32d7b7f831c559c29bc69732411da))


### Bug Fixes

* add league/flysystem-aws-s3-v3 so S3 storage works ([a01b558](https://github.com/NoiXdev/marketix/commit/a01b5580cb54c1e496c11ef2909174ee8bab2053))
* allow SVG logo uploads (image:allow_svg) ([d434ecd](https://github.com/NoiXdev/marketix/commit/d434ecd02c3c3168d9ca241b0c65c02560eb9a1a))
* **i18n:** correct German nav.domains to Domänen ([a9e08d4](https://github.com/NoiXdev/marketix/commit/a9e08d41aaa09679104c308f0c0ebf96bfa5c863))
* **i18n:** normalize Dutch links register to informal je ([de692db](https://github.com/NoiXdev/marketix/commit/de692db590533bc96368f8bc4515c20e57f086dd))
* **i18n:** point targeting add labels at common.actions.add ([94aceb6](https://github.com/NoiXdev/marketix/commit/94aceb6aa4a8f84ff8521edfcfc37f6a1732a372))
* **i18n:** translate links delete dialog, demonstrate :count, dedupe targeting add label ([f61b5ec](https://github.com/NoiXdev/marketix/commit/f61b5ec2237ed2bf349cc9625359a8fd816f9749))
* keep root dispatcher scoped to the app domain group ([688551b](https://github.com/NoiXdev/marketix/commit/688551bc4ce451987c3edb1c058b2060c21f332e))
* open UserMenu dropdown downward in project chooser header ([8c207dc](https://github.com/NoiXdev/marketix/commit/8c207dcdb3122537451208eae2358a086a5280ce))
* **qr:** null out domain_id/slug in version snapshots for static QRs ([f22b7ba](https://github.com/NoiXdev/marketix/commit/f22b7ba2f99453e3cc18492a0f5429111c40f39f))
* **qr:** validate content.extra via rules array, add rejection test ([3171dbd](https://github.com/NoiXdev/marketix/commit/3171dbd90589dfa51f5d33d5b97008d236179c69))
* restore root dispatcher inside domain group, keep app.root name ([354ecdf](https://github.com/NoiXdev/marketix/commit/354ecdfcfc8e7fc8417694d01a7a9794a60fb63e))
* storage test endpoint flashes errors, preserve s3 config on local switch ([f0e93b3](https://github.com/NoiXdev/marketix/commit/f0e93b3d707cce3f297b83be449a850b27575cc2))

## [1.1.1](https://github.com/NoiXdev/marketix/compare/v1.1.0...v1.1.1) (2026-06-19)


### Bug Fixes

* **geoip:** raise memory limit so database extraction doesn't fail ([70a816d](https://github.com/NoiXdev/marketix/commit/70a816df6e39657eb72d815adb94ff5ee080d3ad))

## [1.1.0](https://github.com/NoiXdev/marketix/compare/v1.0.3...v1.1.0) (2026-06-19)


### Features

* **activity-log:** add ActivityRecorder helper for manual events ([1152394](https://github.com/NoiXdev/marketix/commit/1152394ad65b36b1c940eeb6236d7a0356fdbc39))
* **activity-log:** add project-tagging and redaction concern ([6d0fb71](https://github.com/NoiXdev/marketix/commit/6d0fb7197e5e39a6a92ebe9f7a377b12fd4f178f))
* **activity-log:** admin audit view with filters ([4761ae8](https://github.com/NoiXdev/marketix/commit/4761ae83f2b42b7eb9cf30acaa46c8f9e4b3d322))
* **activity-log:** auto-log Domain, QrCode, Pixel, Project ([69c405a](https://github.com/NoiXdev/marketix/commit/69c405a7b334190ad01e93622d087694ef0c95ab))
* **activity-log:** auto-log Url changes with password redaction ([dc0c14f](https://github.com/NoiXdev/marketix/commit/dc0c14f755116bc8aa77c543d0e0e71c35d5e66c))
* **activity-log:** install spatie activitylog with project_id column and custom model ([0aa06ec](https://github.com/NoiXdev/marketix/commit/0aa06ec31a5d45251ac2a261eca704aad12a5e7d))
* **activity-log:** log membership and invitation events ([219c564](https://github.com/NoiXdev/marketix/commit/219c564d58b3374df3fcf1e5db6fabf09162ed96))
* **activity-log:** log security events (login, password, 2FA, passkeys) ([8b584d5](https://github.com/NoiXdev/marketix/commit/8b584d50ba28b81362c7be49e8f3597ed3549159))
* **activity-log:** per-resource history panel with lazy loading ([08f170f](https://github.com/NoiXdev/marketix/commit/08f170fc6321933d7df26b14cbb446f22cba0c31))
* **activity-log:** project activity feed page ([925b936](https://github.com/NoiXdev/marketix/commit/925b936823e3e94e3534690fee319bf1ecca2e8c))
* **activity-log:** schedule daily activity log pruning (365 days) ([3edd461](https://github.com/NoiXdev/marketix/commit/3edd461894d616e1142c7da8c492ae930d249fa5))
* add profile edit page route and controller ([5f7162b](https://github.com/NoiXdev/marketix/commit/5f7162baaf266cc470bb75cc8bc442b6b9d08ad5))
* add profile edit page UI and menu link ([4ff220b](https://github.com/NoiXdev/marketix/commit/4ff220bd537e9350dcf8ab6ba35e46b90103bc64))
* **admin:** add Horizon link to admin sidebar ([335c87e](https://github.com/NoiXdev/marketix/commit/335c87e61231c3effe020a94d864443a8b38b590))
* **auth:** add forced password change page and endpoint ([09a7227](https://github.com/NoiXdev/marketix/commit/09a72275b4eb39aef7cbd5f7dc896a26af1b88a8))
* **auth:** add passkey buttons to login and challenge ([0d87694](https://github.com/NoiXdev/marketix/commit/0d87694194d151bfd5638990f3218ced8626791e))
* **auth:** add passkey second-factor and rename endpoints ([6fbf2c2](https://github.com/NoiXdev/marketix/commit/6fbf2c240c31bc3d6b72f87d2f36621ee8862a92))
* **auth:** add TOTP enable/confirm/disable/recovery management ([1b5f730](https://github.com/NoiXdev/marketix/commit/1b5f730c66cf9682a1947f3cf531c096df5f2a50))
* **auth:** add TOTP support service ([2cae1c2](https://github.com/NoiXdev/marketix/commit/2cae1c2f1a9e55b8ba573017c3c30afb4ea1b940))
* **auth:** add two-factor columns to users ([2c38052](https://github.com/NoiXdev/marketix/commit/2c380524cf324e5121699e0bd3b59981659e0451))
* **auth:** gate flagged users onto forced password change ([f478576](https://github.com/NoiXdev/marketix/commit/f47857650a2cf4ed8bab4c66a29190500b7b73c0))
* **auth:** gate login behind TOTP challenge ([3cc2eae](https://github.com/NoiXdev/marketix/commit/3cc2eaeb0a781987c182cf91491e701efd9f6aee))
* **auth:** install laravel/passkeys and wire User model ([7e85ef2](https://github.com/NoiXdev/marketix/commit/7e85ef24361c66e69d06c289dd7ab84e73b43611))
* **console:** add marketix:create-admin command ([ac83caa](https://github.com/NoiXdev/marketix/commit/ac83caa9bda3c37ce6b330c0a4900ae13aa6ad2d))
* **domains:** add /.well-known/marketix signature route ([445cefb](https://github.com/NoiXdev/marketix/commit/445cefb8ffdb39e0286b2ee7169c96fd5b5f84d0))
* **domains:** add CheckDomainStatusJob as single status write path ([3d7f045](https://github.com/NoiXdev/marketix/commit/3d7f045c2196735bae2886850a139090b0e5184b))
* **domains:** add DNS resolver and certificate reader seams ([ab4685a](https://github.com/NoiXdev/marketix/commit/ab4685a21442d49d4021778e1e3ad3b7d00497c9))
* **domains:** add DomainStatusChecker service ([3fe3d86](https://github.com/NoiXdev/marketix/commit/3fe3d86cf562145145206d9e6fb8c3ac1761cea6))
* **domains:** add on-demand status check endpoint and expose appDomain ([3e9ae6d](https://github.com/NoiXdev/marketix/commit/3e9ae6d5621dab9e8361aced73b36d90254e6af8))
* **domains:** add status columns, derived status accessor, factory ([7f677bf](https://github.com/NoiXdev/marketix/commit/7f677bf6e3fe5403860e4faa7aeb78bf1be0ed98))
* **domains:** check status on create and every 15 minutes ([4073738](https://github.com/NoiXdev/marketix/commit/40737380e2104b29524acf43aebe3052d95098ae))
* **domains:** info box, status pills, and check-now UI ([ee166f5](https://github.com/NoiXdev/marketix/commit/ee166f5811850b64d204c357c856b443efd35304))
* **invitations:** add last_sent_at column and canResend() helper ([af66eea](https://github.com/NoiXdev/marketix/commit/af66eeab0f880c2bdd6360320f754d52e2ee599a))
* **invitations:** add resend button and expired badge to team page ([ce1aec3](https://github.com/NoiXdev/marketix/commit/ce1aec34ee8b1c4b1a8e65ce8ae8f2ff2c153b6c))
* **invitations:** add resend endpoint and surface expired invites ([ac71aeb](https://github.com/NoiXdev/marketix/commit/ac71aeb761df44f6c498d4ce76e4d31eeae3ccd9))
* **layout:** show app version in admin and auth layouts ([19b12a5](https://github.com/NoiXdev/marketix/commit/19b12a5cdae001b2b52f95cf8c51ec39dd962eed))
* **layout:** show app version in sidebar ([18bf983](https://github.com/NoiXdev/marketix/commit/18bf983447a59bf8b771089d293941b7453600da))
* **models:** add HasUlids to all owned models ([7d79024](https://github.com/NoiXdev/marketix/commit/7d790245ea750630dc6ab6e01ab70c4eaf5fce5e))
* **profile:** add 2FA and passkey management UI ([c924a9b](https://github.com/NoiXdev/marketix/commit/c924a9b65d871fee1133c3bd3cfd6b745daa8d91))
* rename commands with marketix prefix ([52e5ef0](https://github.com/NoiXdev/marketix/commit/52e5ef07c6023c942f46c4b19e3ceb19e38eb415))
* **theme:** add cycling ThemeToggle to sidebar ([6423aa5](https://github.com/NoiXdev/marketix/commit/6423aa59a3e889380f4a96e087e6028a3cf342a5))
* **theme:** add theme helper module and useTheme hook ([47f349b](https://github.com/NoiXdev/marketix/commit/47f349b8837eadd2da8648e677d999105564caea))
* **theme:** enable class-based dark mode with anti-flash script ([b91b9a9](https://github.com/NoiXdev/marketix/commit/b91b9a9efab850b0ef83326dbd809aff1f021e8f))
* **ui:** replace native delete confirms with SweetAlert2 ([1010fb2](https://github.com/NoiXdev/marketix/commit/1010fb21d909978b7f551eae0e5145cefa846119))
* **users:** add force_password_change column and cast ([6f8f9be](https://github.com/NoiXdev/marketix/commit/6f8f9be07a40817bb6096442a0102987ce508d9d))
* **users:** admin send password reset link action ([e94a9e4](https://github.com/NoiXdev/marketix/commit/e94a9e4ab069c9f9aaa42d59115e25b612b3da2b))
* **users:** persist force_password_change from admin user form ([f2a14e3](https://github.com/NoiXdev/marketix/commit/f2a14e3a35deed0094aecb35d1790641c88506ad))
* **users:** sectioned user edit page with projects and security actions ([87c4366](https://github.com/NoiXdev/marketix/commit/87c4366563a9b655faa604bb059b7e6dc1b3914d))
* **users:** show flash feedback on user edit page ([dfb74fa](https://github.com/NoiXdev/marketix/commit/dfb74fa8a0f41ffef50b20c6359e2e280bdeea54))
* **users:** user-centric project membership endpoints ([8fe5fd5](https://github.com/NoiXdev/marketix/commit/8fe5fd5325bebf80b37a4641323c87e64ab58fa9))
* validate profile password change with current password ([d58c58e](https://github.com/NoiXdev/marketix/commit/d58c58ec924bbf9e640a4e59a6c04cff9dc37dfa))


### Bug Fixes

* **activity-log:** assert non-empty history in test, fix QrCodes edit spacing ([c873146](https://github.com/NoiXdev/marketix/commit/c8731462b989622de32cd6ed30afd9721ca48559))
* **activity-log:** expose v5 attribute_changes as 'changes' in toFeedArray ([d08574d](https://github.com/NoiXdev/marketix/commit/d08574d4e0439b5a444253dc109df64be279cf96))
* **activity-log:** guard null activity when logging disabled; show project in admin feed ([70992e6](https://github.com/NoiXdev/marketix/commit/70992e60164381774c6c1dbe50db868d5711fb6b))
* **activity-log:** use ULID morphs for activity_log subject/causer ([cbfa083](https://github.com/NoiXdev/marketix/commit/cbfa083b418482c2640cb717d605da5cd383295d))
* **activity-log:** use v5 beforeActivityLogged hook and attribute_changes ([31e22d0](https://github.com/NoiXdev/marketix/commit/31e22d0347fe6d999327e1d620b7d320fbeb893b))
* **auth:** rate-limit 2FA challenge endpoints and address review findings ([0131d7e](https://github.com/NoiXdev/marketix/commit/0131d7ee12819ff63ad03afbafbc9319de9a8ff0))
* **auth:** register reset password URL for custom reset route ([4da2a60](https://github.com/NoiXdev/marketix/commit/4da2a60e9a3360443860519695922ac829d3dea3))
* **demo:** resolve projects by name instead of hardcoded integer ids ([fe42ed8](https://github.com/NoiXdev/marketix/commit/fe42ed8dc8d036cc6ed5791335d5578ccf9eabb7))
* **domains:** harden reachability check against SSRF and tighten cert matching ([5edc23f](https://github.com/NoiXdev/marketix/commit/5edc23fe336989951c9208bdb4e72f62e1d4723d))
* **profile:** disable 2FA disable/regenerate buttons while processing ([14d2b91](https://github.com/NoiXdev/marketix/commit/14d2b91ee3aba4bbebe5c348b45f12524cb912fe))
* **stats:** trust reverse proxy so real client IP is recorded ([59537cc](https://github.com/NoiXdev/marketix/commit/59537ccf2d8b9aa838d7f3c92995c9b6b9f8d7fa))

## [1.0.3](https://github.com/NoiXdev/marketix/compare/v1.0.2...v1.0.3) (2026-06-18)


### Features

* add admin mailer settings controller, request, and routes ([4ae9a7f](https://github.com/NoiXdev/marketix/commit/4ae9a7f8c6dd2312847afabcaf5f877271504ee7))
* add admin mailer settings page and sidebar nav ([965330c](https://github.com/NoiXdev/marketix/commit/965330cb6bd8809b8bf1d7f6cc2be0b936ac3172))
* add blade report templates and vendored chart.js ([445d020](https://github.com/NoiXdev/marketix/commit/445d020bce7d15ad3ca4d29c45aec80bc5a80c57))
* add date-range aware aggregation methods ([03204e6](https://github.com/NoiXdev/marketix/commit/03204e6fdd08014fb33f07ad29f4ac4e2f7b3c4c))
* add Download PDF button with range picker to stats pages ([630a608](https://github.com/NoiXdev/marketix/commit/630a6082852ae9afeda9c091afcfe33e7515f6a6))
* add on-demand PDF report download endpoints ([91b2358](https://github.com/NoiXdev/marketix/commit/91b23581716a6ea5692d6bf0f9f1ec85335a802d))
* add Postal transport and MailSettings backed by spatie/laravel-settings ([74849b6](https://github.com/NoiXdev/marketix/commit/74849b61c04d0045c8c627d21fc6da38dd194662))
* add ReportData DTO and ReportDataService builder ([3496910](https://github.com/NoiXdev/marketix/commit/3496910fb73e5b32b2d34466659b73fee47cb879))
* add ReportDateRange value object for report windows ([0d49db3](https://github.com/NoiXdev/marketix/commit/0d49db37b00aaccf0042c0e1c1a98039d4e8c058))
* add TestMail mailable for admin mailer test-send ([a733447](https://github.com/NoiXdev/marketix/commit/a7334479dfe736524b57a315438ed736884598ca))
* install spatie/laravel-pdf and chromium infra for reports ([405acbe](https://github.com/NoiXdev/marketix/commit/405acbed7795d75890ef1e411bded1732b3fb564))
* override mail config from MailSettings at boot ([d9b30a1](https://github.com/NoiXdev/marketix/commit/d9b30a15bd6e6d68e1d23c387c1d6983652fec01))
* remove public registration ([89a5a91](https://github.com/NoiXdev/marketix/commit/89a5a91823f96689d7a7c2ae9b245dcb2fe93aef))


### Bug Fixes

* address final-review findings (prod deploy doc, factory hygiene, range 422, span test) ([91ad450](https://github.com/NoiXdev/marketix/commit/91ad4501a4c52b9f1d5a82960a1f629b1886da67))
* address review findings on mailer settings ([7e2c3a6](https://github.com/NoiXdev/marketix/commit/7e2c3a6dbd9783960d13e12d83a3045acd62d1ab))
* disable settings auto-discovery in favor of explicit registration ([f5e89cc](https://github.com/NoiXdev/marketix/commit/f5e89cc2a02871044919e0f55fa49a946600782f))
* drop spurious link-report heading; tighten template render test ([224ae90](https://github.com/NoiXdev/marketix/commit/224ae9063bdc4dd4d4d2b22eb31ee2fdc073078d))
* keep mail settings fresh under Octane and queue workers ([95bfff8](https://github.com/NoiXdev/marketix/commit/95bfff8c06861bf40287b86927197dc2d29e6670))
* make StatisticFactory project-consistent and fake traefik job in range test ([cdfec5d](https://github.com/NoiXdev/marketix/commit/cdfec5d7447dacb9c1316e071ba74a55b2588adb))
* move puppeteer to runtime deps and correct prod chrome env var ([5c8863a](https://github.com/NoiXdev/marketix/commit/5c8863af787efacc31ef4555eecaec5bcfde6fe8))
* surface flash banners and SMTP field errors on mailer page ([371688b](https://github.com/NoiXdev/marketix/commit/371688b54421be105f7f58ad8da4b3c4742b6bf3))

## [1.0.2](https://github.com/NoiXdev/marketix/compare/v1.0.1...v1.0.2) (2026-06-17)


### Bug Fixes

* adding missing symfony yaml dependencies ([47d3d62](https://github.com/NoiXdev/marketix/commit/47d3d621f1cdd02e24f9a998ed7db272dba58885))
* horizon gate check ([fb00b91](https://github.com/NoiXdev/marketix/commit/fb00b91d11da32ddc2585e0c46860d861b918e46))
* pint cleanup ([9a151cf](https://github.com/NoiXdev/marketix/commit/9a151cfb8466d11c53d6d77034a59bab13f96b95))

## [1.0.1](https://github.com/NoiXdev/marketix/compare/v1.0.0...v1.0.1) (2026-06-17)


### Bug Fixes

* force SSL scheme ([56b8c7e](https://github.com/NoiXdev/marketix/commit/56b8c7ed18e313cc71a143164e65191693ab45b6))

## [1.0.0](https://github.com/NoiXdev/marketix/compare/e725c216767ec0acddee93a913a96e8ebe30480a...v1.0.0) (2026-06-17)


### Features

* adjust composer, package and docker ([f38c56d](https://github.com/NoiXdev/marketix/commit/f38c56db6d20dbd862e4b86cd608cf082bc928eb))
* initial public release ([e725c21](https://github.com/NoiXdev/marketix/commit/e725c216767ec0acddee93a913a96e8ebe30480a))

