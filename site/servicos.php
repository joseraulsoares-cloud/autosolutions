<?php
// Gerado por build.py. Não editar à mão.
$garc_dados = array();
$garc_noticias = null;
try {
    $garc_app = getenv('GARC_APP');
    if (!$garc_app) {
        $garc_app = dirname(__DIR__) . '/autosolutions-app';
    }
    if (PHP_VERSION_ID >= 70100 && @is_file($garc_app . '/conteudos.php')) {
        require_once $garc_app . '/conteudos.php';
        $garc_dados = garc_dados();
    }
} catch (Exception $e) {
    error_log('GARC conteúdos: ' . $e->getMessage());
} catch (Throwable $e) {
    error_log('GARC conteúdos: ' . $e->getMessage());
}
function garc_v($chave, $padrao)
{
    global $garc_dados;
    $v = isset($garc_dados[$chave]) && is_scalar($garc_dados[$chave]) ? (string) $garc_dados[$chave] : '';
    return htmlspecialchars($v !== '' ? $v : $padrao, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Serviços | AutoSolutions</title>
<meta name="description" content="Programação, clonagem e reparação de módulos, ficheiros ECU/TCU e diagnóstico avançado, para oficinas e profissionais de eletrónica automóvel.">
<meta property="og:title" content="Serviços | AutoSolutions">
<meta property="og:description" content="Programação, clonagem e reparação de módulos, ficheiros ECU/TCU e diagnóstico avançado, para oficinas e profissionais de eletrónica automóvel.">
<meta property="og:locale" content="pt_PT">
<link rel="icon" href="/assets/favicon.ico" sizes="32x32">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/apple-touch-icon.png">
<link rel="preload" href="/assets/fonts/barlow-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/barlow-condensed-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/styles.css">
<script src="/assets/main.js" defer></script>
</head>
<body>
<a class="skip" href="#conteudo">Saltar para o conteúdo</a>
<header class="site-header">
  <div class="wrap">
    <a class="brand" href="/" aria-label="AutoSolutions &amp; Consulting, página inicial">
      <svg class="brand-defs" width="0" height="0" aria-hidden="true" focusable="false"><defs><g id="lg-marca"><path style="fill:var(--logo-prata)" transform="translate(842 1253) scale(1 -1)" d="M597 513 c-2 -3 -4 -9 -7 -16 -7 -16 -39 -81 -50 -101 -7 -12 -12 -20 -33 -52 -13 -20 -38 -54 -53 -71 -4 -5 -10 -11 -12 -15 -6 -7 -51 -52 -63 -62 -7 -6 -21 -18 -34 -28 -47 -39 -149 -101 -179 -110 -1 0 -6 -2 -10 -4 -4 -2 -12 -5 -18 -7 -5 -2 -16 -6 -25 -9 -26 -10 -29 -11 -39 -14 -6 -1 -13 -3 -16 -4 -4 -1 -11 -3 -16 -4 -6 -1 -13 -3 -15 -3 -3 -1 -9 -2 -13 -3 -11 -2 -15 -4 -10 -7 3 -1 80 -1 90 0 4 1 13 2 20 2 27 4 76 14 94 20 2 0 9 3 17 5 7 2 16 6 21 7 5 2 13 5 18 7 27 10 90 44 110 61 3 2 9 7 13 10 32 24 74 70 100 108 24 36 29 44 50 87 16 33 25 53 38 94 9 25 11 33 13 44 1 2 2 7 3 11 1 4 2 8 2 9 0 2 1 5 2 8 1 3 2 7 2 11 0 3 1 8 1 12 3 9 2 18 -1 14z"/><path style="fill:var(--logo-cinza)" transform="translate(672 1212) scale(1 -1)" d="M206 642 c-4 -4 -10 -10 -12 -14 -9 -12 -28 -35 -53 -66 -3 -3 -7 -8 -9 -11 -3 -3 -7 -9 -11 -13 -4 -4 -9 -11 -13 -16 -4 -5 -8 -10 -10 -12 -9 -10 -27 -35 -27 -37 0 -4 -6 -3 210 -4 124 0 208 -1 209 -1 4 -2 2 -6 -21 -48 -113 -204 -284 -358 -456 -409 -19 -6 -14 -8 18 -8 36 0 87 5 114 11 2 1 6 2 8 2 10 2 27 7 43 11 21 6 58 19 77 27 6 2 14 5 17 6 48 20 105 52 152 85 41 29 100 82 129 116 39 46 59 72 84 114 38 61 72 136 88 195 5 16 12 44 12 46 0 1 1 5 2 8 3 10 4 22 1 24 -1 1 -47 1 -273 1 l-272 0 -7 -7z"/><path style="fill:var(--logo-azul)" transform="translate(0 1181) scale(1 -1)" d="M784 1178 c-8 0 -15 -1 -17 -2 -3 0 -9 -1 -15 -2 -6 0 -14 -1 -18 -2 -4 -1 -9 -2 -11 -2 -3 0 -8 -1 -11 -2 -4 -1 -9 -2 -11 -2 -1 0 -5 -1 -8 -2 -4 -1 -7 -2 -9 -2 -1 0 -5 -1 -8 -2 -4 -1 -10 -3 -14 -4 -18 -5 -32 -9 -41 -13 -19 -7 -29 -11 -37 -14 -4 -2 -11 -5 -15 -7 -69 -31 -134 -77 -191 -135 -10 -10 -21 -22 -25 -26 -3 -5 -10 -13 -15 -19 -30 -37 -58 -84 -79 -129 -13 -29 -28 -71 -33 -91 0 -3 -2 -11 -4 -17 -6 -24 -10 -47 -14 -79 -4 -32 -3 -98 1 -121 1 -5 2 -10 2 -12 0 -7 6 -37 11 -59 2 -7 4 -16 5 -20 3 -15 5 -15 14 -7 27 24 77 52 118 66 4 1 9 3 11 3 10 4 47 13 57 14 14 2 16 5 14 14 -1 3 -2 9 -2 13 0 3 -1 11 -2 16 -2 12 -2 53 0 61 1 3 2 12 2 20 0 7 2 16 2 18 1 3 2 7 2 9 0 2 1 6 2 10 1 4 2 9 3 11 1 4 2 8 6 23 23 74 77 148 146 195 34 25 77 45 116 55 4 1 12 3 17 4 6 2 11 3 13 3 1 0 7 1 12 2 5 1 12 2 15 2 3 0 9 1 14 2 12 2 54 2 65 -1 5 0 11 -1 14 -1 6 0 20 -2 38 -6 70 -16 137 -54 189 -106 20 -20 18 -20 31 -7 4 5 14 14 20 20 7 6 18 16 26 24 13 12 28 26 72 65 29 27 40 38 40 41 0 4 -28 33 -50 52 -5 4 -12 10 -14 12 -31 27 -89 64 -137 86 -17 7 -26 11 -27 11 0 0 -5 2 -11 4 -19 7 -22 8 -43 14 -18 5 -21 6 -30 8 -5 1 -14 3 -19 4 -14 3 -32 6 -44 7 -6 1 -13 2 -16 2 -7 1 -91 2 -107 1z M566 482 c-13 0 -26 -1 -28 -2 -3 0 -10 -1 -17 -2 -7 -1 -15 -2 -18 -2 -3 -1 -7 -2 -10 -2 -2 0 -6 0 -8 -1 -3 -1 -12 -3 -26 -6 -14 -3 -39 -12 -65 -22 -43 -17 -96 -52 -135 -89 -13 -12 -17 -14 -22 -14 -2 0 -7 -1 -12 -2 -5 -1 -11 -2 -13 -2 -5 0 -24 -4 -54 -10 -65 -15 -109 -39 -138 -78 -10 -13 -8 -15 4 -6 47 35 100 56 176 68 7 1 16 3 21 4 5 0 14 1 21 2 7 1 15 1 18 2 8 1 30 3 44 3 5 1 17 1 27 2 22 1 153 1 200 0 53 -1 50 -2 59 1 11 5 40 14 50 17 5 2 12 4 16 5 4 1 8 2 9 2 1 0 6 1 10 2 20 4 28 6 31 6 2 0 6 1 9 2 3 0 11 2 18 2 6 0 15 2 20 2 5 1 14 2 20 2 30 0 52 3 59 9 9 7 -1 9 -47 11 -31 1 -122 1 -134 -1 -4 0 -11 -1 -17 -2 -7 -1 -16 -2 -20 -3 -5 -1 -11 -2 -12 -2 -12 0 -47 -15 -86 -38 -12 -7 -15 -7 -43 -4 -15 2 -17 2 -22 1 -10 -4 -28 -3 -34 1 l-6 3 -34 1 c-19 1 -46 1 -60 1 -36 0 -36 0 -9 23 29 24 59 43 95 58 14 6 51 18 55 18 1 0 6 1 10 2 7 2 15 3 41 8 5 0 14 2 21 2 6 1 13 1 15 2 6 1 84 3 97 3 19 -2 76 -1 78 0 2 2 9 11 9 13 0 4 -6 5 -24 6 -10 1 -21 1 -24 2 -15 2 -78 3 -115 2z M481 268 c-3 -1 -7 -2 -8 -2 -8 0 -32 -11 -47 -20 -33 -22 -63 -67 -67 -101 0 -4 -1 -11 -2 -16 -3 -19 5 -28 10 -12 3 12 8 18 11 15 2 -1 16 -12 22 -18 5 -4 29 -23 43 -32 42 -30 106 -64 146 -77 10 -4 11 -4 18 -1 4 1 11 3 17 5 36 11 79 27 110 41 62 30 113 61 167 104 19 15 19 16 -2 16 -9 0 -22 -1 -31 -2 -20 -3 -69 -2 -84 0 -5 1 -13 2 -19 2 -7 0 -13 1 -17 2 -4 1 -10 2 -13 2 -2 0 -8 1 -11 2 -3 1 -8 2 -9 2 -2 0 -6 1 -9 2 -4 1 -7 2 -8 2 -3 0 -34 10 -40 12 -2 1 -9 4 -14 6 -30 11 -76 37 -105 59 -14 11 -13 11 -35 11 -15 0 -19 0 -23 -2z M319 241 c-3 -1 -23 -5 -44 -9 -7 -1 -14 -3 -17 -4 -4 -1 -9 -2 -12 -2 -9 -1 -14 -3 -17 -6 -3 -2 -4 -2 -16 -2 -8 0 -15 -1 -21 -2 -27 -6 -35 -8 -45 -9 -4 -1 -10 -2 -13 -3 -4 0 -12 -1 -17 -2 -12 -1 -25 -4 -26 -6 -1 -3 83 -3 96 0 5 1 13 3 18 4 5 1 10 2 11 2 1 0 4 1 7 1 3 1 11 3 19 5 16 3 30 6 38 8 17 4 17 0 2 -16 -10 -10 -11 -12 -5 -16 6 -5 16 -3 25 6 12 12 33 42 33 47 0 4 -8 6 -16 4z M8 179 c-7 -3 -8 -8 -1 -29 5 -17 9 -19 26 -20 6 -1 23 -2 38 -2 14 -1 37 -2 50 -3 64 -3 63 -3 75 -10 4 -3 12 -7 16 -9 l7 -4 28 0 c46 0 48 1 16 10 -13 3 -18 7 -46 30 -2 2 -5 4 -7 5 -5 1 -67 2 -71 1 -3 -1 -12 -1 -43 -2 -5 -1 -20 -1 -32 -1 l-23 -1 -4 4 c-4 4 -11 14 -16 24 -5 8 -7 9 -13 7z"/></g><g id="lg-palavra"><path style="fill:var(--logo-azul)" transform="translate(0 354) scale(1 -1)" d="M185 351 c-7 0 -16 -1 -19 -2 -3 -1 -7 -2 -8 -2 -7 0 -38 -10 -53 -18 -54 -25 -88 -66 -100 -120 -4 -15 -4 -49 -1 -62 1 -5 2 -9 2 -10 0 -13 19 -49 36 -68 31 -37 87 -63 130 -62 14 0 58 0 84 0 11 0 37 7 56 16 57 27 89 76 90 139 0 14 0 17 -1 19 l-2 3 -84 0 c-92 1 -101 1 -104 -2 -2 -4 -2 -42 1 -45 l3 -2 59 0 c71 0 65 1 60 -13 -18 -55 -105 -84 -181 -58 -30 10 -54 27 -70 51 -4 7 -13 24 -13 26 0 1 -1 5 -2 8 -2 6 -2 9 -2 28 l0 22 3 11 c11 34 30 54 66 72 8 5 33 13 37 13 1 0 5 1 9 2 11 3 50 3 63 0 5 -1 10 -2 11 -2 8 0 43 -15 57 -23 8 -5 8 -5 27 14 17 18 19 20 17 24 -3 6 -42 25 -61 31 -4 1 -11 3 -15 4 -3 1 -8 2 -10 2 -1 0 -6 1 -10 2 -9 2 -52 3 -75 2z M1829 351 c-9 0 -17 -1 -18 -2 -2 0 -6 -1 -11 -2 -4 -1 -10 -2 -12 -2 -3 -1 -10 -3 -15 -5 -53 -15 -99 -51 -120 -94 -4 -10 -11 -28 -11 -31 0 -1 -1 -5 -2 -9 -2 -5 -2 -10 -2 -28 -1 -91 64 -156 172 -173 16 -2 76 -3 88 -1 2 0 8 1 12 2 36 6 72 20 98 39 14 10 14 10 -10 27 -25 18 -23 17 -37 9 -32 -19 -62 -26 -105 -26 -29 0 -30 0 -54 6 -111 28 -138 152 -46 212 15 9 47 22 57 22 1 0 6 1 11 2 11 3 52 3 65 0 5 -1 10 -2 12 -2 10 0 44 -14 60 -25 14 -9 11 -11 41 12 19 14 19 15 6 25 -29 22 -57 34 -101 42 -12 2 -53 3 -78 2z M743 346 c-2 -1 -5 -6 -9 -12 -4 -7 -8 -15 -11 -19 -2 -4 -8 -15 -13 -23 -5 -9 -10 -19 -12 -23 -9 -17 -12 -22 -22 -39 -6 -11 -19 -34 -28 -51 -10 -18 -22 -39 -26 -47 -5 -8 -14 -23 -19 -34 -6 -11 -15 -25 -19 -32 -4 -7 -9 -17 -12 -22 -2 -5 -7 -13 -9 -17 -12 -19 -12 -18 26 -18 36 0 32 -1 41 16 4 7 9 16 12 20 2 4 5 11 7 15 3 4 5 9 6 10 1 1 4 7 8 14 3 6 11 20 17 32 12 20 18 32 35 63 4 7 10 17 13 23 3 6 8 14 10 19 3 5 10 16 15 26 14 27 12 28 30 -7 7 -13 15 -28 19 -34 8 -15 28 -53 34 -64 2 -5 7 -14 11 -21 4 -7 10 -19 15 -28 5 -9 12 -22 16 -30 4 -8 8 -14 8 -15 0 0 3 -5 6 -10 3 -6 7 -13 9 -16 1 -3 4 -8 5 -9 l3 -3 26 -1 c45 -1 44 -1 33 19 -3 5 -6 10 -6 10 0 1 -13 24 -27 51 -4 6 -8 13 -9 16 -1 2 -6 11 -11 19 -4 8 -11 21 -16 30 -5 9 -11 21 -15 28 -4 6 -10 18 -14 25 -4 7 -9 16 -11 20 -2 4 -8 14 -12 23 -5 8 -12 21 -15 28 -4 7 -10 18 -14 25 -19 34 -22 41 -25 43 -3 3 -45 3 -50 0z M1129 345 l-2 -3 0 -164 0 -164 2 -3 3 -2 26 0 c21 0 26 0 28 1 1 2 2 5 2 142 l1 140 2 2 c2 2 4 2 89 2 l87 -1 8 -2 c24 -8 37 -18 46 -35 l5 -10 0 -14 c1 -32 -19 -54 -57 -64 l-12 -3 -51 0 c-50 0 -54 0 -54 -3 0 -2 151 -152 154 -154 3 -2 79 -1 81 0 4 3 2 5 -23 30 -59 57 -81 79 -81 81 0 2 4 4 10 5 56 13 89 46 95 96 4 40 -12 77 -45 99 -14 9 -47 22 -57 22 -2 0 -8 1 -13 2 -10 2 -14 2 -126 2 l-115 0 -3 -2z"/></g><g id="lg-lema"><path style="fill:var(--logo-cinza)" transform="translate(1152 115) scale(1 -1)" d="M32 110 c-10 -6 -15 -16 -12 -27 3 -6 2 -7 -6 -15 -15 -14 -16 -30 -2 -37 7 -4 22 -3 30 1 7 3 9 4 11 1 4 -4 12 -5 14 -2 2 2 2 2 -1 8 -4 6 -4 7 2 16 3 4 5 8 6 10 2 9 -9 11 -13 1 -4 -9 -7 -10 -13 -2 -4 7 -4 7 5 16 20 19 4 43 -21 30z m16 -11 c3 -4 3 -8 -1 -12 -7 -6 -13 -5 -13 4 -1 8 8 13 14 8z m-16 -36 c2 -1 10 -13 10 -16 0 -7 -21 -9 -24 -1 -4 8 7 22 14 17z M144 111 c-18 -4 -25 -14 -31 -45 -4 -18 -1 -28 8 -33 7 -5 29 -5 37 -1 8 4 18 15 18 21 0 4 -10 6 -13 2 -1 -1 -4 -5 -6 -7 -10 -11 -28 -9 -31 3 0 5 4 30 7 35 8 17 26 19 34 4 6 -10 15 -9 15 2 0 16 -18 25 -38 19z M533 111 c-4 -5 -2 -11 5 -11 5 0 8 3 8 7 0 6 -8 8 -13 4z M460 110 c-3 -2 -8 -23 -15 -65 -3 -14 -2 -17 5 -16 5 1 6 3 7 9 1 3 2 9 3 14 1 5 3 13 4 19 1 5 3 13 4 18 4 19 1 28 -8 21z M493 109 c-2 -2 -3 -4 -3 -8 -1 -5 -5 -11 -7 -11 -7 0 -9 -9 -3 -12 3 -2 5 -5 3 -9 -1 -2 -1 -5 -1 -7 0 -2 -1 -7 -2 -11 -4 -14 2 -22 17 -22 6 0 7 0 10 2 4 5 2 10 -5 10 -8 0 -10 8 -6 24 3 10 4 12 9 12 11 0 15 11 5 13 -7 1 -8 3 -6 12 2 8 -6 12 -11 7z M288 90 c-1 0 -5 -1 -7 -2 -4 -1 -5 -1 -8 0 -3 1 -8 1 -11 0 -2 -1 -3 -3 -6 -17 -7 -33 -8 -38 -5 -40 7 -5 11 -1 13 12 6 30 10 36 22 35 7 -1 10 -4 9 -10 0 -7 -2 -19 -3 -23 -4 -9 -1 -17 5 -16 5 1 7 4 8 12 1 3 2 8 3 12 7 24 -2 40 -20 37z M341 89 c-3 0 -6 -2 -7 -2 -18 -13 -13 -29 10 -34 9 -2 11 -8 3 -13 -5 -3 -10 -3 -15 1 -8 6 -16 5 -15 -2 3 -14 37 -14 47 0 7 11 2 21 -14 26 -10 2 -13 6 -9 12 3 4 8 5 15 1 9 -5 13 -4 13 2 0 8 -15 13 -28 9z M580 89 c-8 -2 -9 -2 -13 -1 -10 4 -12 1 -17 -26 0 -5 -2 -12 -2 -15 -4 -14 -3 -18 3 -18 5 0 7 3 9 13 4 15 6 24 7 27 8 14 28 11 24 -5 0 -2 -1 -5 -1 -7 0 -1 -1 -6 -2 -9 -3 -10 -2 -17 1 -18 7 -3 11 2 12 12 1 3 2 9 3 13 7 26 -2 40 -24 34z M641 90 c-14 -3 -20 -10 -24 -26 -6 -24 2 -37 20 -35 12 2 12 2 13 -1 1 -5 -7 -14 -13 -14 -5 -1 -7 0 -12 5 -12 10 -22 1 -11 -10 17 -17 48 -3 52 23 0 3 2 8 2 10 1 3 2 7 2 9 0 3 1 8 2 11 1 3 2 8 2 9 0 2 1 6 2 9 2 8 -2 12 -10 9 -4 -2 -6 -2 -13 0 -6 2 -7 2 -12 1z m12 -13 c4 -2 5 -6 5 -13 -2 -23 -28 -32 -28 -10 0 17 11 29 23 23z M204 87 c-20 -11 -26 -46 -9 -56 6 -3 22 -4 29 0 21 11 26 49 8 57 -8 3 -20 3 -28 -1z m21 -11 c10 -8 0 -36 -14 -35 -13 0 -15 12 -7 29 4 8 15 11 21 6z M388 89 c-2 -1 -5 -8 -6 -17 -1 -3 -2 -8 -2 -10 -2 -6 -2 -21 -1 -25 3 -7 6 -8 17 -8 11 1 17 1 25 1 6 -1 7 1 10 19 2 8 4 18 5 23 3 13 3 17 -3 17 -6 0 -8 -2 -10 -14 -6 -28 -10 -34 -20 -34 -12 0 -13 5 -7 29 4 16 1 23 -8 19z M531 89 c-3 -2 -3 -2 -7 -20 -1 -6 -3 -14 -4 -18 -4 -17 -4 -22 3 -22 5 0 8 3 9 12 1 4 3 12 4 17 6 27 6 28 3 30 -3 2 -4 2 -8 1z M720 70 c-1 -2 -2 -4 -2 -5 0 -1 1 -3 2 -5 l3 -2 97 0 c77 0 98 0 99 1 3 3 4 8 1 10 l-3 3 -97 0 -97 0 -3 -2z"/><path style="fill:var(--logo-azul)" transform="translate(0 89) scale(1 -1)" d="M624 85 c-16 -7 -24 -22 -17 -35 2 -4 13 -11 18 -11 12 0 23 -11 17 -18 -8 -8 -20 -8 -30 1 -12 10 -23 4 -15 -8 9 -15 44 -16 57 -1 15 16 10 29 -12 37 -20 6 -24 10 -17 18 6 8 16 7 24 -1 10 -9 21 -3 15 8 -7 11 -26 16 -40 10z M757 85 c-3 -3 -4 -7 -13 -52 -1 -6 -3 -13 -4 -17 -1 -9 -1 -11 1 -12 3 -1 8 -1 10 0 2 2 7 18 7 23 0 1 1 5 2 9 2 7 5 20 6 30 1 3 2 8 2 10 3 10 -4 15 -11 9z M912 86 c-4 -1 -6 -9 -2 -11 3 -2 10 -1 12 2 5 6 -1 12 -10 9z M362 85 c-2 -2 -3 -3 -28 -46 -18 -32 -19 -32 -16 -34 4 -5 13 -1 18 7 3 6 5 7 20 7 16 0 17 -1 20 -9 4 -10 18 -10 17 -1 -1 2 -2 8 -2 14 -1 6 -3 13 -3 17 -1 3 -2 7 -2 10 0 2 -1 8 -2 13 -1 5 -2 11 -2 13 0 4 -2 9 -5 9 -4 1 -12 1 -15 0z m7 -23 c1 0 1 -3 1 -6 0 -2 1 -7 1 -11 3 -10 0 -12 -11 -11 -11 0 -11 2 -4 15 8 15 12 18 13 13z M501 85 c-4 -2 -5 -4 -6 -10 -2 -9 -2 -10 -7 -11 -9 -2 -12 -9 -4 -12 5 -3 5 -4 4 -12 -3 -10 -3 -26 -1 -30 5 -10 28 -10 28 0 0 3 -3 5 -6 5 -2 0 -4 1 -6 3 l-3 3 1 11 c2 11 4 16 7 19 3 4 4 30 1 33 -2 2 -6 2 -8 1z M867 85 c-3 -2 -5 -6 -5 -11 -1 -7 -2 -9 -7 -10 -9 -3 -12 -10 -5 -13 6 -2 6 -9 1 -28 -2 -7 2 -16 9 -19 5 -2 18 -1 20 1 4 4 1 10 -4 10 -7 0 -11 6 -8 14 0 3 1 8 2 11 0 3 2 8 3 10 1 2 2 5 2 6 0 1 0 3 1 4 2 4 2 22 0 24 -2 2 -6 3 -9 1z M553 64 c-23 -7 -35 -44 -18 -57 5 -5 25 -6 32 -2 19 8 28 40 15 53 -6 6 -19 8 -29 6z m12 -12 c7 -3 8 -6 5 -21 -3 -17 -27 -23 -27 -6 0 17 12 31 22 27z M697 63 c-25 -6 -36 -46 -16 -57 11 -7 33 -3 41 7 9 10 10 19 4 36 -5 15 -12 19 -29 14z m13 -11 c5 -3 7 -8 5 -16 -3 -16 -7 -20 -17 -20 -10 0 -13 5 -10 16 0 2 1 5 2 8 3 10 11 15 20 12z M951 63 c-16 -4 -26 -19 -25 -39 1 -16 6 -21 26 -21 17 0 25 7 31 24 10 26 -6 43 -32 36z m13 -11 c9 -4 6 -29 -3 -35 -9 -6 -18 -1 -19 9 -1 18 10 31 22 26z M1028 63 l-7 -3 -5 2 c-9 4 -12 2 -15 -15 -2 -7 -4 -16 -5 -21 -4 -18 -4 -23 3 -23 7 0 9 3 11 13 4 25 8 34 18 36 11 2 16 -6 12 -18 -1 -4 -2 -8 -2 -9 0 -2 -1 -6 -1 -9 -3 -10 -2 -13 5 -13 6 0 12 11 12 21 0 2 1 6 2 10 8 21 -7 36 -28 29z M1091 64 c-15 -5 -23 -19 -16 -28 3 -3 16 -9 20 -9 8 0 8 -11 -1 -13 -5 -1 -6 -1 -13 2 -11 5 -19 1 -13 -6 9 -12 38 -10 46 3 9 12 3 22 -15 26 -12 3 -14 11 -3 15 3 1 4 1 10 -2 8 -4 10 -5 13 -2 10 7 -13 18 -28 14z M416 63 c-2 -1 -5 -7 -6 -14 0 -2 -1 -8 -2 -12 -4 -18 -3 -26 5 -32 4 -3 17 -3 24 0 5 1 5 1 8 0 10 -5 17 3 17 17 0 1 1 5 2 9 1 3 2 7 2 10 0 2 1 7 2 10 3 9 2 13 -5 13 -7 0 -10 -6 -13 -23 -3 -18 -9 -26 -19 -26 -7 0 -11 9 -8 20 7 24 5 33 -7 28z M825 62 c-3 -2 -5 -7 -8 -22 -4 -20 -11 -28 -22 -24 -7 2 -7 9 -1 33 2 12 1 14 -6 14 -6 0 -9 -2 -10 -9 0 -2 -1 -8 -2 -12 -5 -19 -4 -33 4 -37 5 -2 17 -3 24 -1 3 2 5 2 8 0 10 -3 13 -1 16 11 3 13 7 31 9 43 1 5 -7 8 -12 4z M909 63 c-4 -1 -6 -4 -7 -12 -10 -47 -10 -48 -1 -48 6 0 8 3 11 21 1 6 3 15 4 20 3 13 3 15 2 17 -2 2 -7 3 -9 2z M4 44 c-3 -3 -2 -9 1 -11 2 -2 268 -2 271 0 2 2 2 10 0 12 -2 1 -23 1 -136 1 l-134 0 -2 -2z"/></g></defs></svg><svg class="brand-logo brand-logo-largo" viewBox="0 0 8691.9 1253" aria-hidden="true" focusable="false"><defs><clipPath id="lg-corte-largo"><rect x="299.75" y="-2" width="1545.5" height="119"/></clipPath></defs><use href="#lg-marca"/><g transform="translate(247.71 363.37) scale(4.5762)"><use href="#lg-lema" clip-path="url(#lg-corte-largo)"/></g></svg><svg class="brand-logo brand-logo-curto" viewBox="0 0 6187.42 1253" aria-hidden="true" focusable="false"><defs><clipPath id="lg-corte-curto"><rect x="299.75" y="-2" width="838.5" height="119"/></clipPath></defs><use href="#lg-marca"/><g transform="translate(-13.57 313.25) scale(5.4478)"><use href="#lg-lema" clip-path="url(#lg-corte-curto)"/></g></svg>
    </a>
    <nav class="nav" aria-label="Principal" data-open="false">
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-list"><span class="nav-toggle-bars" aria-hidden="true"><span></span><span></span><span></span></span>Menu</button>
      <ul class="nav-list" id="nav-list">
        <li><a href="/">Início</a></li>
        <li><a href="/servicos" aria-current="page">Serviços</a></li>
        <li><a href="/noticias">Notícias</a></li>
        <li><a href="/sobre">Sobre</a></li>
        <li><a href="/contacto">Contacto</a></li>
        <li class="nav-account"><a href="/area-cliente">Área de cliente</a></li>
      </ul>
    </nav>
  </div>
</header>
<main id="conteudo">

<section class="page-head">
  <div class="wrap">
    <h1>Serviços</h1>
    <p class="lead">Programação, clonagem, reparação de módulos, ficheiros ECU/TCU e diagnóstico avançado.</p>
    <div class="svc-intro">
      <p>Soluções técnicas de eletrónica automóvel para oficinas, preparadores e profissionais do setor, com serviços especializados em unidades de controlo eletrónico, reprogramação de software e recuperação de módulos.</p>
      <p>Trabalhamos com ficheiros preparados individualmente para cada viatura, referência de hardware e versão de software, assegurando a compatibilidade e a validação técnica de cada intervenção.</p>
      <p>Disponibilizamos também serviços de reparação e programação de módulos enviados por oficinas de todo o país.</p>
      <p class="horario" id="horario"><strong>Horário de atendimento:</strong> <?= garc_v('horario', '8h30–17h00') ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap temas" data-temas>
    <nav class="temas-lista" aria-label="Temas desta página">
      <ol>
        <li><a href="#chiptuning" data-tema-link>Chiptuning</a></li>
        <li><a href="#admissao-escape" data-tema-link>Admissão e escape</a></li>
        <li><a href="#correcoes" data-tema-link>Correções de software</a></li>
        <li><a href="#emissoes" data-tema-link>Sistemas de emissões</a></li>
        <li><a href="#ecu" data-tema-link>ECU</a></li>
        <li><a href="#modulos" data-tema-link>Módulos de carroçaria</a></li>
        <li><a href="#airbag" data-tema-link>Airbag / SRS</a></li>
        <li><a href="#quadrantes" data-tema-link>Quadrantes</a></li>
        <li><a href="#imobilizadores" data-tema-link>Imobilizadores e chaves</a></li>
        <li><a href="#verificacao" data-tema-link>Verificação de ficheiros</a></li>
        <li><a href="#diagnostico" data-tema-link>Diagnóstico avançado</a></li>
        <li><a href="#profissionais" data-tema-link>Serviços B2B</a></li>
      </ol>
    </nav>
    <div class="temas-conteudo">
        <section class="tema" id="chiptuning" aria-labelledby="chiptuning-titulo" data-tema>
          <h2 id="chiptuning-titulo" tabindex="-1">Chiptuning &amp; Reprogramação</h2>
          <p>Recalibração e otimização de software de gestão do motor e transmissão, através de análise e edição dos mapas de controlo.</p>
          <h3>Stage 1 / Stage 2</h3>
          <ul class="svc-lista">
            <li>Stage 1: otimização da calibração original, incluindo gestão de binário, pressão de turbo, injeção e limitadores.</li>
            <li>Stage 2: calibração específica para configurações mecânicas modificadas, considerando os componentes instalados e os respetivos limites técnicos.</li>
          </ul>
          <h3>TCU / TCM – Reprogramação de caixas automáticas</h3>
          <ul class="svc-lista">
            <li>TCU Stage 1.</li>
            <li>Ajustamento de gestão de binário.</li>
            <li>Otimização dos pontos de passagem de caixa.</li>
            <li>Gestão de pressões e estratégias de funcionamento.</li>
            <li>Adaptação da transmissão à calibração do motor.</li>
          </ul>
          <h3>Torque Monitoring</h3>
          <p>Análise e calibração dos modelos de binário e respetivos limitadores, assegurando a coerência entre os valores calculados, solicitados e efetivamente produzidos pelo motor, preservando as proteções funcionais.</p>
          <h3>Sport Display</h3>
          <p>Configuração e adaptação das indicações de potência, binário e pressão de turbo nos sistemas de visualização desportiva.</p>
        </section>
        <section class="tema" id="admissao-escape" aria-labelledby="admissao-escape-titulo" data-tema>
          <h2 id="admissao-escape-titulo" tabindex="-1">Admissão, Escape &amp; Gestão do Motor</h2>
          <p>Diagnóstico, parametrização e calibração dos sistemas de admissão, gestão de ar e escape.</p>
          <ul class="svc-lista svc-colunas">
            <li>Swirl Flaps: diagnóstico, adaptação e parametrização das borboletas de turbulência.</li>
            <li>Exhaust Flap: diagnóstico e configuração da válvula de escape.</li>
            <li>TVA: diagnóstico e adaptação do atuador da borboleta de admissão.</li>
            <li>MAF: diagnóstico e calibração da gestão de massa de ar.</li>
            <li>MAP: análise e calibração dos parâmetros de pressão.</li>
            <li>Sensores e atuadores: diagnóstico, verificação de sinais e adaptação após substituição.</li>
          </ul>
          <p>Intervenções orientadas para o correto funcionamento dos componentes e compatibilidade entre hardware e software.</p>
        </section>
        <section class="tema" id="correcoes" aria-labelledby="correcoes-titulo" data-tema>
          <h2 id="correcoes-titulo" tabindex="-1">Correções &amp; Otimização de Software</h2>
          <p>Análise e correção de problemas de calibração, parametrização e funcionamento identificados em determinadas versões de software.</p>
          <h3>Oil Pressure Fix</h3>
          <p>Diagnóstico e correção de problemas relacionados com a gestão e monitorização da pressão de óleo, após verificação da origem da anomalia.</p>
          <h3>Hot Start Fix</h3>
          <p>Análise e correção de problemas de arranque a quente, com revisão dos parâmetros de arranque e injeção.</p>
          <h3>Start-Stop</h3>
          <p>Diagnóstico, configuração e adaptação dos parâmetros de funcionamento do sistema Start &amp; Stop, de acordo com as funcionalidades e requisitos aplicáveis ao veículo.</p>
          <h3>Software Recovery</h3>
          <ul class="svc-lista">
            <li>Recuperação de software original.</li>
            <li>Reposição de ficheiros ORI.</li>
            <li>Recuperação de unidades com programação interrompida.</li>
            <li>Correção de incompatibilidades de software.</li>
            <li>Recuperação de unidades bloqueadas, quando tecnicamente possível.</li>
          </ul>
        </section>
        <section class="tema" id="emissoes" aria-labelledby="emissoes-titulo" data-tema>
          <h2 id="emissoes-titulo" tabindex="-1">Sistemas de Emissões – DPF / FAP / EGR / SCR</h2>
          <p>Diagnóstico avançado, análise de parâmetros, recuperação e reparação de sistemas de controlo de emissões e pós-tratamento dos gases de escape.</p>
          <h3>DPF / FAP – Filtro de partículas</h3>
          <ul class="svc-lista svc-colunas">
            <li>Diagnóstico de saturação e contrapressão.</li>
            <li>Análise de pressão diferencial.</li>
            <li>Verificação de sensores e temperaturas.</li>
            <li>Diagnóstico de falhas de regeneração.</li>
            <li>Regeneração assistida.</li>
            <li>Limpeza e recuperação de filtros.</li>
            <li>Adaptação e parametrização após intervenção.</li>
          </ul>
          <h3>EGR – Recirculação dos gases de escape</h3>
          <ul class="svc-lista">
            <li>Diagnóstico de válvulas EGR.</li>
            <li>Verificação de comandos e posições.</li>
            <li>Análise de valores reais e funcionamento.</li>
            <li>Limpeza, reparação e substituição.</li>
            <li>Adaptação e parametrização após substituição.</li>
          </ul>
          <h3>SCR / AdBlue</h3>
          <ul class="svc-lista svc-colunas">
            <li>Diagnóstico do sistema de redução catalítica seletiva.</li>
            <li>Análise de bombas e sistemas de dosagem.</li>
            <li>Diagnóstico de sensores NOx.</li>
            <li>Verificação de injetores e circuitos AdBlue.</li>
            <li>Reparação e substituição de componentes.</li>
            <li>Inicialização e parametrização após reparação.</li>
          </ul>
          <h3>Lambda / O2</h3>
          <ul class="svc-lista">
            <li>Diagnóstico de sondas lambda.</li>
            <li>Análise de sinais e valores de funcionamento.</li>
            <li>Verificação dos circuitos de aquecimento.</li>
            <li>Adaptação e calibração após substituição.</li>
          </ul>
        </section>
        <section class="tema" id="ecu" aria-labelledby="ecu-titulo" data-tema>
          <h2 id="ecu-titulo" tabindex="-1">ECU – Clonagem, Reparação &amp; Programação</h2>
          <p>Serviços especializados em unidades de controlo eletrónico do motor e transmissão.</p>
          <ul class="svc-lista svc-colunas">
            <li>Clonagem de ECU.</li>
            <li>Transferência de dados entre unidades.</li>
            <li>Leitura e escrita de memórias FLASH e EEPROM.</li>
            <li>Recuperação de dados e software.</li>
            <li>Recuperação de ECU bloqueadas.</li>
            <li>Reparação eletrónica de unidades de controlo.</li>
            <li>Programação e reprogramação.</li>
            <li>Adaptação de unidades novas e usadas.</li>
            <li>Inicialização e parametrização.</li>
            <li>Recuperação de comunicação e falhas de programação.</li>
          </ul>
          <p><strong>Famílias de unidades:</strong> Bosch, Siemens/Continental, Delphi, Denso, Marelli, Valeo e outras.</p>
        </section>
        <section class="tema" id="modulos" aria-labelledby="modulos-titulo" data-tema>
          <h2 id="modulos-titulo" tabindex="-1">Módulos Eletrónicos &amp; Unidades de Carroçaria</h2>
          <p>Clonagem, reparação, programação, transferência de dados e adaptação de módulos eletrónicos de diferentes fabricantes.</p>
          <h3>Módulos abrangidos:</h3>
          <ul class="svc-lista svc-colunas">
            <li>BSI – Body Systems Interface.</li>
            <li>BSM – Boîtier de Servitude Moteur.</li>
            <li>UCH – Unidade de Controlo do Habitáculo.</li>
            <li>BCM – Body Control Module.</li>
            <li>CAS – Car Access System.</li>
            <li>FEM / BDC – Módulos de eletrónica de carroçaria.</li>
            <li>SAM – Signal Acquisition Module.</li>
            <li>EWS – Electronic Immobilizer.</li>
            <li>EZS / ESL – Sistemas de ignição e bloqueio da direção.</li>
            <li>Outros módulos de controlo e distribuição eletrónica.</li>
          </ul>
          <p>Serviços de clonagem, transferência de dados, recuperação, programação e configuração de módulos.</p>
        </section>
        <section class="tema" id="airbag" aria-labelledby="airbag-titulo" data-tema>
          <h2 id="airbag-titulo" tabindex="-1">Airbag / SRS – Reparação &amp; Recuperação</h2>
          <p>Diagnóstico e intervenção em módulos de controlo dos sistemas de retenção e segurança passiva.</p>
          <ul class="svc-lista svc-colunas">
            <li>Diagnóstico de módulos Airbag / SRS.</li>
            <li>Recuperação de unidades eletrónicas.</li>
            <li>Reset e reposição de dados após reparação e verificação do sistema.</li>
            <li>Clonagem e transferência de dados.</li>
            <li>Programação de módulos de substituição.</li>
            <li>Diagnóstico de sensores de impacto.</li>
            <li>Análise de circuitos e comunicação.</li>
            <li>Adaptação e parametrização de unidades.</li>
          </ul>
        </section>
        <section class="tema" id="quadrantes" aria-labelledby="quadrantes-titulo" data-tema>
          <h2 id="quadrantes-titulo" tabindex="-1">Quadrantes &amp; Painéis de Instrumentos</h2>
          <p>Reparação, clonagem, programação e recuperação de dados de painéis de instrumentos.</p>
          <ul class="svc-lista svc-colunas">
            <li>Clonagem de quadrantes.</li>
            <li>Transferência de dados EEPROM e FLASH.</li>
            <li>Recuperação de software.</li>
            <li>Reparação eletrónica de quadrantes.</li>
            <li>Diagnóstico de falhas de comunicação.</li>
            <li>Programação e configuração de unidades de substituição.</li>
            <li>Adaptação e sincronização com os restantes módulos do veículo.</li>
          </ul>
        </section>
        <section class="tema" id="imobilizadores" aria-labelledby="imobilizadores-titulo" data-tema>
          <h2 id="imobilizadores-titulo" tabindex="-1">Imobilizadores, Chaves &amp; Sistemas de Acesso</h2>
          <p>Diagnóstico, programação e adaptação de sistemas de autorização de arranque e acesso ao veículo.</p>
          <ul class="svc-lista svc-colunas">
            <li>Programação e adaptação de chaves.</li>
            <li>Configuração de comandos.</li>
            <li>Recuperação de dados de imobilizador.</li>
            <li>Sincronização ECU / BSI / UCH / BCM.</li>
            <li>Clonagem de módulos de imobilizador.</li>
            <li>Adaptação de módulos usados.</li>
            <li>Diagnóstico de sistemas CAS, FEM, BDC, EWS e EZS.</li>
          </ul>
        </section>
        <section class="tema" id="verificacao" aria-labelledby="verificacao-titulo" data-tema>
          <h2 id="verificacao-titulo" tabindex="-1">Verificação &amp; Preparação de Ficheiros</h2>
          <p>Serviço destinado a oficinas e preparadores que necessitam de análise técnica de ficheiros originais ou previamente modificados.</p>
          <h3>Correção de Checksum</h3>
          <p>Verificação e correção dos algoritmos de integridade dos ficheiros, de acordo com a unidade de controlo e versão de software.</p>
          <h3>Revisão de Mapas</h3>
          <ul class="svc-lista">
            <li>Análise de ficheiros ORI e MOD.</li>
            <li>Verificação de mapas modificados.</li>
            <li>Identificação de alterações e incoerências.</li>
            <li>Análise de limitadores e parâmetros de gestão.</li>
            <li>Verificação da compatibilidade entre versões de software.</li>
          </ul>
          <h3>Preparação de Ficheiros</h3>
          <ul class="svc-lista">
            <li>Identificação de ECU e software.</li>
            <li>Preparação individualizada por hardware e software.</li>
            <li>Leitura, comparação e análise de ficheiros.</li>
            <li>Preparação de ficheiros para programação.</li>
            <li>Validação técnica antes da escrita.</li>
          </ul>
          <p>Os ficheiros são preparados de acordo com os dados específicos de cada pedido, evitando soluções genéricas ou ficheiros não identificados.</p>
        </section>
        <section class="tema" id="diagnostico" aria-labelledby="diagnostico-titulo" data-tema>
          <h2 id="diagnostico-titulo" tabindex="-1">Diagnóstico Avançado &amp; Apoio Técnico a Oficinas</h2>
          <p>Para situações em que uma simples leitura de avarias não é suficiente.</p>
          <ul class="svc-lista svc-colunas">
            <li>Avarias intermitentes e falhas de comunicação entre módulos.</li>
            <li>Problemas de sincronização entre unidades eletrónicas.</li>
            <li>Diagnóstico de sistemas de gestão do motor.</li>
            <li>Sistemas de pós-tratamento: DPF, EGR e SCR.</li>
            <li>Análise de sensores e atuadores através de valores reais.</li>
            <li>Diagnóstico de falhas elétricas e eletrónicas.</li>
            <li>Recuperação de módulos sem comunicação.</li>
            <li>Análise de parâmetros e funcionamento de sistemas.</li>
            <li>Apoio técnico durante processos de reparação.</li>
            <li>Assistência na identificação de avarias complexas.</li>
          </ul>
        </section>
        <section class="tema" id="profissionais" aria-labelledby="profissionais-titulo" data-tema>
          <h2 id="profissionais-titulo" tabindex="-1">Serviços Profissionais B2B – Oficinas &amp; Preparadores</h2>
          <p>A AutoSolutions disponibiliza uma estrutura de apoio técnico especializada para oficinas, eletricistas auto e profissionais de eletrónica automóvel.</p>
          <h3>Serviços para profissionais:</h3>
          <ul class="svc-lista svc-colunas">
            <li>Preparação e fornecimento de ficheiros ECU/TCU.</li>
            <li>Clonagem e reparação de módulos.</li>
            <li>Programação e adaptação de unidades eletrónicas.</li>
            <li>Recuperação de ECU e módulos bloqueados.</li>
            <li>Verificação de ficheiros de terceiros.</li>
            <li>Análise de software e identificação de mapas.</li>
            <li>Diagnóstico eletrónico especializado.</li>
            <li>Apoio técnico em situações complexas.</li>
          </ul>
          <h3>Receção de módulos e ficheiros a nível nacional.</h3>
          <p>As oficinas podem enviar as unidades eletrónicas para análise e intervenção, recebendo posteriormente os módulos reparados ou programados, acompanhados da respetiva informação técnica.</p>
        </section>
        <nav class="temas-passos" aria-label="Mudar de tema" data-temas-passos hidden>
          <a class="btn btn-secondary" data-anterior><span aria-hidden="true">←</span> Anterior</a>
          <span class="temas-contador" data-contador></span>
          <a class="btn btn-secondary" data-seguinte>Seguinte <span aria-hidden="true">→</span></a>
        </nav>
    </div>
  </div>
</section>

<section class="section svc-fecho-sec">
  <div class="wrap svc-fecho">
    <p class="svc-assinatura"><strong>AutoSolutions &amp; Consulting</strong></p>
    <p>Eletrónica automóvel | ECU &amp; TCU | Clonagem | Reparação | Programação | Diagnóstico avançado</p>
    <p>Soluções técnicas para oficinas e profissionais.</p>
    <p class="small muted"><em>Todas as intervenções são realizadas no respeito pelas especificações técnicas, requisitos de homologação, segurança e legislação aplicável. As alterações de calibração e características dos veículos estão sujeitas aos procedimentos de aprovação legalmente exigíveis.</em></p>
  </div>
</section>
</main>
<footer class="site-footer">
  <div class="footer-legal">
    <div class="wrap">
      <p>GARC – Soluções Técnicas, Unipessoal Lda. Sede: Rua do Morangal, n.º 205, Traseiras, Fração S, 4410-385 Vila Nova de Gaia. Matriculada na Conservatória do Registo Comercial de Vila Nova de Gaia com o número único de matrícula e de pessoa coletiva 505743973.</p>
      <ul class="legal-links">
        <li><a class="lre" href="https://www.livroreclamacoes.pt/" target="_blank" rel="noopener">Livro de Reclamações Eletrónico</a></li>
        <li><a href="/privacidade">Política de privacidade</a></li>
        <li><a href="/termos">Termos de utilização</a></li>
      </ul>
      <p>© 2026 GARC – Soluções Técnicas</p>
    </div>
  </div>
</footer>
<a class="wa-float" href="https://wa.me/351913027543?text=Ol%C3%A1%21%20Tenho%20uma%20quest%C3%A3o%20sobre%20os%20servi%C3%A7os%20da%20AutoSolutions." target="_blank" rel="noopener" aria-label="Falar connosco pelo WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3h11A2.5 2.5 0 0 1 20 5.5v8a2.5 2.5 0 0 1-2.5 2.5H11l-4.6 3.7a.6.6 0 0 1-1-.47V16H6.5A2.5 2.5 0 0 1 4 13.5z"/></svg><span>WhatsApp</span></a>
</body>
</html>
