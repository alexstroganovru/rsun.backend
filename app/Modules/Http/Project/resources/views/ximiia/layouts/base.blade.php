@php
    use App\View\Components\SeoMeta\SeoMetaData;
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;

    /** @var string $templateDir */

    /** @var ?SeoMetaData $seo */
    /** @var BasketResponse $basket */

    $templateDir = 'http://localhost:3000';

    $miniBasketExtendedClass = '';
    $basket->productList->count > 0 && $miniBasketExtendedClass .= ' isActive';
    Request::routeIs('web.project.basket.index') && $miniBasketExtendedClass .= ' inBasket';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta :seo="($seo ?? null)"/>

    <link href="{{ $templateDir }}/img/favicon/favicon.ico" rel="shortcut icon" type="image/x-icon">
    <link href="{{ $templateDir }}/img/favicon/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="{{ $templateDir }}/img/favicon/apple-touch-icon-72x72.png" rel="apple-touch-icon" sizes="72x72">
    <link href="{{ $templateDir }}/img/favicon/apple-touch-icon-114x114.png" rel="apple-touch-icon" sizes="114x114">

    <!-- Bootstrap v3.3.4 Normalizer -->
    <style>
        html {
            font-family: sans-serif;
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%
        }

        body {
            margin: 0
        }

        article, aside, details, figcaption, figure, footer, header, hgroup, main, menu, nav, section, summary {
            display: block
        }

        audio, canvas, progress, video {
            display: inline-block;
            vertical-align: baseline
        }

        audio:not([controls]) {
            display: none;
            height: 0
        }

        [hidden], template {
            display: none
        }

        a {
            background-color: transparent
        }

        a:active, a:hover {
            outline: 0
        }

        abbr[title] {
            border-bottom: 1px dotted
        }

        b, strong {
            font-weight: bold
        }

        dfn {
            font-style: italic
        }

        h1 {
            font-size: 2em;
            margin: 0.67em 0
        }

        mark {
            background: #ff0;
            color: #000
        }

        small {
            font-size: 80%
        }

        sub, sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline
        }

        sup {
            top: -0.5em
        }

        sub {
            bottom: -0.25em
        }

        img {
            border: 0
        }

        svg:not(:root) {
            overflow: hidden
        }

        figure {
            margin: 1em 40px
        }

        hr {
            -moz-box-sizing: content-box;
            -webkit-box-sizing: content-box;
            box-sizing: content-box;
            height: 0
        }

        pre {
            overflow: auto
        }

        code, kbd, pre, samp {
            font-family: monospace, monospace;
            font-size: 1em
        }

        button, input, optgroup, select, textarea {
            color: inherit;
            font: inherit;
            margin: 0
        }

        button {
            overflow: visible;
            background-color: transparent;
            border: 0;
        }

        button, select {
            text-transform: none
        }

        button, html input[type="button"], input[type="reset"], input[type="submit"] {
            -webkit-appearance: button;
            cursor: pointer
        }

        button[disabled], html input[disabled] {
            cursor: default
        }

        button::-moz-focus-inner, input::-moz-focus-inner {
            border: 0;
            padding: 0
        }

        input {
            line-height: normal
        }

        input[type="checkbox"], input[type="radio"] {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            padding: 0
        }

        input[type="number"]::-webkit-inner-spin-button, input[type="number"]::-webkit-outer-spin-button {
            height: auto
        }

        input[type="search"] {
            -webkit-appearance: textfield;
            -moz-box-sizing: content-box;
            -webkit-box-sizing: content-box;
            box-sizing: content-box
        }

        input[type="search"]::-webkit-search-cancel-button, input[type="search"]::-webkit-search-decoration {
            -webkit-appearance: none
        }

        fieldset {
            border: 1px solid #c0c0c0;
            margin: 0 2px;
            padding: 0.35em 0.625em 0.75em
        }

        legend {
            border: 0;
            padding: 0
        }

        textarea {
            overflow: auto
        }

        optgroup {
            font-weight: bold
        }

        table {
            border-collapse: collapse;
            border-spacing: 0
        }

        td, th {
            padding: 0
        }

        * {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box
        }

        *:before, *:after {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box
        }

        html {
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0)
        }

        body {
            font-family: sans-serif;
            font-size: 14px;
            line-height: 1.42857143;
            color: #333;
            background-color: #fff
        }

        input, button, select, textarea {
            font-family: inherit;
            font-size: inherit;
            line-height: inherit
        }

        a {
            color: #337ab7;
            text-decoration: none
        }

        a:hover, a:focus {
            color: #23527c;
            text-decoration: underline
        }

        a:focus {
            outline: thin dotted;
            outline: 5px auto -webkit-focus-ring-color;
            outline-offset: -2px
        }

        figure {
            margin: 0
        }

        img {
            vertical-align: middle
        }

        [role="button"] {
            cursor: pointer
        }
    </style>

    <!-- Load CSS, CSS Localstorage & WebFonts Main Function -->
    <script>
        !function (e) {
            "use strict";

            function t(e, t, n) {
                e.addEventListener ? e.addEventListener(t, n, !1) : e.attachEvent && e.attachEvent("on" + t, n)
            }

            function n(t, n) {
                return e.localStorage && localStorage[t + "_content"] && localStorage[t + "_file"] === n
            }

            function a(t, a) {
                if (e.localStorage && e.XMLHttpRequest) n(t, a) ? o(localStorage[t + "_content"]) : l(t, a); else {
                    var s = r.createElement("link");
                    s.href = a, s.id = t, s.rel = "stylesheet", s.type = "text/css", r.getElementsByTagName("head")[0].appendChild(s), r.cookie = t
                }
            }

            function l(e, t) {
                var n = new XMLHttpRequest;
                n.open("GET", t, !0), n.onreadystatechange = function () {
                    4 === n.readyState && 200 === n.status && (o(n.responseText), localStorage[e + "_content"] = n.responseText, localStorage[e + "_file"] = t)
                }, n.send()
            }

            function o(e) {
                var t = r.createElement("style");
                t.setAttribute("type", "text/css"), r.getElementsByTagName("head")[0].appendChild(t), t.styleSheet ? t.styleSheet.cssText = e : t.innerHTML = e
            }

            var r = e.document;
            e.loadCSS = function (e, t, n) {
                var a, l = r.createElement("link");
                if (t) a = t; else {
                    var o;
                    o = r.querySelectorAll ? r.querySelectorAll("style,link[rel=stylesheet],script") : (r.body || r.getElementsByTagName("head")[0]).childNodes, a = o[o.length - 1]
                }
                var s = r.styleSheets;
                l.rel = "stylesheet", l.href = e, l.media = "only x", a.parentNode.insertBefore(l, t ? a : a.nextSibling);
                var c = function (e) {
                    for (var t = l.href, n = s.length; n--;) if (s[n].href === t) return e();
                    setTimeout(function () {
                        c(e)
                    })
                };
                return l.onloadcssdefined = c, c(function () {
                    l.media = n || "all"
                }), l
            }, e.loadLocalStorageCSS = function (l, o) {
                n(l, o) || r.cookie.indexOf(l) > -1 ? a(l, o) : t(e, "load", function () {
                    a(l, o)
                })
            }
        }(this);
    </script>

    <!-- Load CSS Start -->
    <script>loadLocalStorageCSS("webfonts", "https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap");</script>
    <script>loadCSS("{{ $templateDir }}/css/main.min.css?ver=1.0.0", false, "all");</script>
    <!-- Load CSS Compiled without JS -->
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
            rel="stylesheet">
        <link href="{{ $templateDir }}/css/main.min.css" rel="stylesheet">
    </noscript>
    <!-- Load CSS End -->

<?php ?>@yield('head')
</head>
<body>
    <section class="header" id="header">
        <header class="header-header">
            <div class="header-location">
                <a href="javascript:void(0)">
                    <i class="icon icon-header-location"></i>
                    <span>Екатеринбург</span>
                </a>
            </div>
            <nav class="header-wrap">
<?php     ?>@if(isset($headerMenu) && !empty($headerMenu->elements))
                @include('http_project::ximiia.layouts.menu.headerMenu', ['menu' => $headerMenu])
<?php     ?>@endif
            </nav>
        </header>
        <main class="header-main">
            <section class="header-logo">
                <a href="/">
                    <img src="">
                    <span>Бытовая химия оптом в Екатеринбурге</span>
                </a>
            </section>
            <section class="header-wrap">
                {{--
                    <a class="js-baseMenu-toggle" href="javascript:void(0)">
                        <i class="icon icon-header-baseMenu"></i>
                        <i class="icon icon-header-baseMenu-close"></i>
                        <span>Меню</span>
                    </a>
                    <form class="header-search js-search-toggle">
                        <div class="field-input">
                            <div class="field-input-wrap">
                                <input autocomplete="off" id="search" placeholder="Найти на rsun" type="search">
                                <a class="js-search-clear" href="javascript:void(0)">
                                    <i class="icon icon-header-search-clear"></i>
                                </a>
                                <button><i class="icon icon-header-search"></i></button>
                            </div>
                        </div>
                    </form>
                --}}
            </section>
            <section class="header-buttons">
                <div class="phones">
                    <a href="javascript:void(0)">+7 (343) 343 43 43</a>
                </div>
                <a class="js-callback-toggle" href="javascript:void(0)">
                    <i class="icon icon-header-callback"></i>
                </a>
                <div class="minBasket{!! $miniBasketExtendedClass !!} js-basket-inner">
                    <a class="minBasket-link" href="{{ route('web.project.basket.index') }}">
                        <span class="js-basket-total-count">{!! $basket->productList->count > 0 ? $basket->productList->count : "" !!}</span>
                        <i class="icon icon-header-minBasket"></i>
                    </a>
                    <div class="minBasket-inner">
                        <div class="minBasket-wrap">
                            <dl>
                                <dt>Сумма заказа:</dt>
                                <dd>
                                    <span class="js-basket-total-amount">{{ $basket->amounts->total }}</span>
                                    {!! printCurrency($basket->amounts->currency) !!}
                                </dd>
                            </dl>
                            @php
                                /*
                                <div style="display: none">
                                    TODO: внедрить вывод списка товаров для мини корзины
                                </div>
                                <a href="javascript:void(0)" class="js-minBasket-list-toggle">
                                    <span>---- показать список заказа ----</span>
                                    <span>свернуть</span>
                                </a>
                                */
                            @endphp
                        </div>
                        <a class="toBasket" href="{{ route('web.project.basket.index') }}">перейти в корзину</a>
                    </div>
                </div>
            </section>
        </main>

    {{--
        <div class="modal-baseMenu">
            <div class="modal-baseMenu-inner">
                <div class="modal-baseMenu-wrap">
                    <header class="modal-baseMenu-header"></header>
                    <section class="modal-baseMenu-main">
                        <aside class="modal-baseMenu-aside">
                            <menu>menu</menu>
                        </aside>
                        <main class="modal-baseMenu-content">main</main>
                    </section>
                    <footer class="modal-baseMenu-footer">footer</footer>
                </div>
                <div class="modal-baseMenu-backdrop"></div>
            </div>
        </div>
    --}}
    </section>

<?php ?>@yield('wrap')

    <section class="footer">
        <div class="footer-inner">
            <header class="footer-header"></header>
            <main class="footer-main"></main>
            <footer class="footer-footer"></footer>
        </div>
    </section>

    <!--[if lt IE 9]>
    <script src="{{ $templateDir }}/js/html5shiv/es5-shim.min.js"></script>
    <script src="{{ $templateDir }}/js/html5shiv/html5shiv.min.js"></script>
    <script src="{{ $templateDir }}/js/html5shiv/html5shiv-printshiv.min.js"></script>
    <script src="{{ $templateDir }}/js/respond/respond.min.js"></script>
    <![endif]-->

    <!-- Load Scripts Start -->
    <script>
        let scr = {
            "scripts": [
                {"src": "{{ $templateDir }}/js/libs.js", "async": false},
                {"src": "{{ $templateDir }}/js/common.js", "async": false}
            ]
        };
        !function (t, n, r) {
            "use strict";
            var c = function (t) {
                if ("[object Array]" !== Object.prototype.toString.call(t)) return !1;
                for (var r = 0; r < t.length; r++) {
                    var c = n.createElement("script"), e = t[r];
                    c.src = e.src, c.async = e.async, n.body.appendChild(c)
                }
                return !0
            };
            t.addEventListener ? t.addEventListener("load", function () {
                c(r.scripts);
            }, !1) : t.attachEvent ? t.attachEvent("onload", function () {
                c(r.scripts)
            }) : t.onload = function () {
                c(r.scripts)
            }
        }(window, document, scr);
    </script>
    <!-- Load Scripts End -->

<?php ?>@yield('footer')
</body>
