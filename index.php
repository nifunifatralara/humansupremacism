<?php
//error_reporting(E_ALL);
$debug = false;
if (isset($_GET['debug'])) $debug = true;

$urlAux = '';
if ($debug) $urlAux = '?debug=true';

$videosIds = array(
  'do not watch' => 'cerPge0ZOtI',
  'dominion' => 'LQRAfJyEsko',
  'eating our way to extinction' => array(
     'en' => 'OxAIxIngMFM',
     'es' => 'muqverJnnUc',
     'it' => '6ew6V9TVbac',
     'fr' => '2s4EYAeZt9I',
     'de' => 'oLVju2PXwAs',
     'cn' => 'i0h1-RqAeB8',
   ),
  'forks over knives' => 'EjTWFoqLy34',
  'the game changers' => 'rTGM2KjNGUU',
  'tips mic vegan' => 'j0EjlNIvd58',
  'tips stay vegan' => 'hGFKEZXmMP8',
);

$dominionPlayers = array(
  'en' => '89232d42-e290-40fc-917d-5669478ee73b',
  'de' => 'eba1dc19-db0f-4378-9eaf-f6d31777d095',
  'fr' => '0987ec27-855b-4f03-850f-a7863b7591f8',
  'it' => '807b47bc-1e41-4984-ad0a-bb8d5888651d',
  'es' => '8ec5e9a2-ba0d-4d7d-a0e9-e73fb7ea44d4',
);

/* $videosIds = array(
 *   'do not watch' => 'cerPge0ZOtI',
 *   'dominion' => 'LQRAfJyEsko',
 *   'eating our way to extinction' => array(
 *     'en' => 'LaPge01NQTQ',
 *     'es' => 'NW663nybCCQ',
 *     'it' => '6ew6V9TVbac',
 *     'fr' => '2s4EYAeZt9I',
 *     'de' => 'oLVju2PXwAs',
 *     // 'cn' => '中文',
 *   ),
 *   'forks over knives' => '3iXKwoSiwA8', //'ICDRYEpNYtI',
 *   'the game changers' => 'iSpglxHTJVM',
 *   'tips mic vegan' => 'j0EjlNIvd58',
 *   'tips stay vegan' => 'hGFKEZXmMP8',
 * ); */

$videosTitles = array(
  'do not watch' => 'DontWatch.Org',
  'dominion' => 'Dominion',
  'eating our way to extinction' => 'Eating Our Way To Extinction',
  'forks over knives' => 'Forks Over Knives',
  'the game changers' => 'The Game Changers',
  'tips mic vegan' => 'Tips by Mic The Vegan',
  'tips stay vegan' => 'How to go and stay Vegan',
);

$videosThumbnails = array(
  'do not watch' => 'dont-watch-thumbnail.png',
  'dominion' => 'dominion-documentary-thumbnail.jpg',
  'eating our way to extinction' => 'eating-to-extinction-documentary-thumbnail.jpg',
  'forks over knives' => 'forks-over-knives-documentary-thumbnail.jpg',
  'the game changers' => 'the-game-changers-documentary-thumbnail.jpg',
  'tips mic vegan' => 'mic-vegan-tips-for-new-vegans.jpg',
  'tips stay vegan' => 'tips-to-go-stay-vegan-thumbnail.jpg',
);

$uri = $_SERVER['REQUEST_URI'];

$lang = 'en';
$validLangs = array('es', 'it', 'fr', 'de', 'cn');
foreach ($validLangs as $validLang) {
  if (strpos($uri, '/' . $validLang) !== false and file_exists('lang/' . $lang . '.php')) {
    $lang = $validLang;
  }
}
require('lang/' . $lang . '.php');

$base = getenv('STATIC_BASE') ?: '/';
if (!getenv('STATIC_BASE') && $_SERVER['HTTP_HOST'] == 'localhost') {
  $base = '/humansupremacism.com/';
}

function video($videoIdentifier, $width = '100%', $height = '100%') { // $width = 560, $height = 315

  global $lang, $videosIds, $videosTitles, $videosThumbnails;

  if (!isset($videosIds[$videoIdentifier])) return false;

  $videoId = $videosIds[$videoIdentifier];
  if (is_array($videoId)) {
    $videoId = $videoId[$lang];
  }

  $videoTitle = $videosTitles[$videoIdentifier];
  if (is_array($videoTitle)) {
    $videoTitle = $videoTitle[$lang];
  }

  $videoThumbnail = $videosThumbnails[$videoIdentifier];

  $host = 'youtube-nocookie.com';
  /* $host = 'youtube-nocookie.com';
   * if (in_array($videoIdentifier, array('forks over knives', 'eating our way to extinction'))) {
   *   $host = 'yewtu.be';
   * } */

  $url = 'https://www.' . $host . '/embed/' . $videoId;// . '?autoplay=1&lightbox=1';

  /* if ($videoIdentifier == 'dominion') {
   *   $url = 'https://embed.watchdominion.org/dominion/embed.html?referrer=humansupremacism.com';
   * } */
  /* if ($videoIdentifier == 'dominion') {
   *   $url = 'https://player.mediadelivery.net/embed/135301/89232d42-e290-40fc-917d-5669478ee73b?autoplay=false&loop=false&muted=false&preload=false';
   * } */


  if ($videoIdentifier == 'dominion') {

    global $dominionPlayers;

    $playerId = isset($dominionPlayers[$lang])
    ? $dominionPlayers[$lang]
              : $dominionPlayers['en'];

    $url = 'https://player.mediadelivery.net/embed/135301/' . $playerId .
           '?autoplay=false&loop=false&muted=false&preload=false';
  }

  if ($videoIdentifier == 'do not watch') {
    $url = 'https://embed.watchdominion.org/dont-watch/embed.html';
  }

  return '<iframe
    width="' . $width . '"
    height="' . $height . '"
    src="' . $url . '"
    srcdoc="<script>function loadingVideo (obj) { obj.innerHTML = \'<span>...</span>\'; } </script><style>*{padding:0;margin:0;overflow:hidden}html,body{height:100%; background-color:black}img,span{position:absolute;width:100%;top:0;bottom:0;margin:auto}span{height:1.5em;text-align:center;font:48px/1.5 sans-serif;color:white;text-shadow:0 0 0.5em black}</style><a href=\'' . $url . '\' class=\'videoImg\' onclick=\'loadingVideo(this)\'><img src=\'imgs/' . $videoThumbnail . '\' alt=\'' . $videoTitle . '\'><span>▶</span></a>"
    frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
    allowfullscreen
    title=""
  ></iframe>';
}

?><!doctype html>
<html lang="<?php echo $lang ?>">
<head>
	<meta charset="UTF-8">
  <base href="<?php echo $base ?>">
	<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, viewport-fit=cover">
	<meta name="apple-mobile-web-app-capable" content="yes" />

  <meta name="description" content="<?php echo lang('META DESCRIPTION') ?>" />

	<!-- Page Title -->
	<title><?php echo lang('META TITLE') ?></title>

	<!-- Compressed Styles -->
	<link href="css/slides.min.css" rel="stylesheet" type="text/css">

	<!-- Custom Styles -->
	<!-- <link href="css/custom.css" rel="stylesheet" type="text/css"> -->

	<!-- Custom Scripts -->
	<!-- <script src="js/custom.js"></script> -->

	<!-- Fonts and Material Icons -->
  <link rel="stylesheet" as="font" href="css/googlefonts.css"/>
  <!--	<link rel="stylesheet" as="font" href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,600,700|Material+Icons"/> -->

<?php /* ?>

  <style type="text/css">

    .vplayer {
        margin-bottom: 30px;
        position: relative;
        padding-top: 56.25%;
        overflow: hidden;
        cursor: pointer;
        background-color: #000;
    }
    .vplayer img {
        top: 0;
        left: 0;
        width: 100%;
        opacity: 0.7;
    }
    .vplayer .plybtn {
        box-shadow: 0 0 30px rgba( 0, 0, 0, 0.6);
        width: 90px;
        height: 60px;
        background-color: #333;
        z-index: 1;
        opacity: 0.8;
        border-radius: 6px;
    }
    .vplayer .plybtn:before {
        content: "";
        border-style: solid;
        border-width: 15px 0 15px 26.0px;
        border-color: transparent transparent transparent #fff;
    }
    .vplayer img,
    .vplayer .plybtn {
        cursor: pointer;
    }
    .vplayer img,
    .vplayer iframe,
    .vplayer .plybtn,
    .vplayer .plybtn:before {
        position: absolute;
    }
    .vplayer .plybtn,
    .vplayer .plybtn:before {
        top: 50%;
        left: 50%;
        transform: translate3d( -50%, -50%, 0);
    }
    .vplayer iframe {
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
    }
  </style>
<?php */ ?>

<link rel="apple-touch-icon" sizes="180x180" href="icons/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="icons/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="icons/favicon-16x16.png">
<link rel="manifest" href="icons/site.webmanifest">

<script data-goatcounter="https://tralaralala.goatcounter.com/count"
        async src="https://gc.zgo.at/count.js"></script>

</head>
<body class="slides chain simplifiedMobile animated">

<?php /* ?>

<!-- SVG Library -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">

  <symbol id="close" viewBox="0 0 30 30"><path d="M15 0c-8.3 0-15 6.7-15 15s6.7 15 15 15 15-6.7 15-15-6.7-15-15-15zm5.7 19.3c.4.4.4 1 0 1.4-.2.2-.4.3-.7.3s-.5-.1-.7-.3l-4.3-4.3-4.3 4.3c-.2.2-.4.3-.7.3s-.5-.1-.7-.3c-.4-.4-.4-1 0-1.4l4.3-4.3-4.3-4.3c-.4-.4-.4-1 0-1.4s1-.4 1.4 0l4.3 4.3 4.3-4.3c.4-.4 1-.4 1.4 0s.4 1 0 1.4l-4.3 4.3 4.3 4.3z"/></symbol>

  <symbol id="close-small" viewBox="0 0 11 11"><path d="M6.914 5.5l3.793-3.793c.391-.391.391-1.023 0-1.414s-1.023-.391-1.414 0l-3.793 3.793-3.793-3.793c-.391-.391-1.023-.391-1.414 0s-.391 1.023 0 1.414l3.793 3.793-3.793 3.793c-.391.391-.391 1.023 0 1.414.195.195.451.293.707.293s.512-.098.707-.293l3.793-3.793 3.793 3.793c.195.195.451.293.707.293s.512-.098.707-.293c.391-.391.391-1.023 0-1.414l-3.793-3.793z"/></symbol>

  <symbol id="arrow-left" viewBox="0 0 29 56"><path d="M28.7.3c.4.4.4 1 0 1.4l-26.3 26.3 26.3 26.3c.4.4.4 1 0 1.4-.4.4-1 .4-1.4 0l-27-27c-.4-.4-.4-1 0-1.4l27-27c.3-.3 1-.4 1.4 0z"/></symbol>

  <symbol id="arrow-right" viewBox="0 0 29 56"><path d="M.3 55.7c-.4-.4-.4-1 0-1.4l26.3-26.3-26.3-26.3c-.4-.4-.4-1 0-1.4.4-.4 1-.4 1.4 0l27 27c.4.4.4 1 0 1.4l-27 27c-.3.3-1 .4-1.4 0z"/></symbol>

  <symbol id="back" viewBox="0 0 20 20"><path d="M2.3 10.7l5 5c.4.4 1 .4 1.4 0s.4-1 0-1.4l-3.3-3.3h11.6c.6 0 1-.4 1-1s-.4-1-1-1h-11.6l3.3-3.3c.4-.4.4-1 0-1.4-.2-.2-.4-.3-.7-.3s-.5.1-.7.3l-5 5c-.2.2-.3.5-.3.7 0 .2.1.5.3.7z"/></symbol>

  <symbol id="menu" viewBox="0 0 18 18"><path d="M16 5h-14c-.6 0-1-.4-1-1 0-.5.4-1 1-1h14c.5 0 1 .4 1 1s-.4 1-1 1zm-14 5h14c.5 0 1-.4 1-1 0-.5-.4-1-1-1h-14c-.6 0-1 .4-1 1s.4 1 1 1zm14 3h-14c-.5 0-1 .4-1 1 0 .5.4 1 1 1h14c.5 0 1-.4 1-1s-.4-1-1-1z"/></symbol>

  <symbol id="share" viewBox="0 0 18 18"><path d="M16 8c-.6 0-1 .4-1 1v6h-12v-6c0-.6-.4-1-1-1s-1 .4-1 1v6c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-6c0-.6-.4-1-1-1zm-2.3-2.3c.4-.4.4-1 0-1.4l-4-4c-.4-.4-1-.4-1.4 0l-4 4c-.4.4-.4 1 0 1.4s1 .4 1.4 0l2.3-2.3v7.6c0 .6.4 1 1 1s1-.4 1-1v-7.6l2.3 2.3c.4.4 1 .4 1.4 0z"/></symbol>

  <symbol id="arrow-down" viewBox="0 0 24 24"><path d="M12 18c-.2 0-.5-.1-.7-.3l-11-10c-.4-.4-.4-1-.1-1.4.4-.4 1-.4 1.4-.1l10.4 9.4 10.3-9.4c.4-.4 1-.3 1.4.1.4.4.3 1-.1 1.4l-11 10c-.1.2-.4.3-.6.3z"/></symbol>

  <symbol id="arrow-up" viewBox="0 0 24 24"><path d="M11.9 5.9c.2 0 .5.1.7.3l11 10c.4.4.4 1 .1 1.4-.4.4-1 .4-1.4.1l-10.4-9.4-10.3 9.4c-.4.4-1 .3-1.4-.1-.4-.4-.3-1 .1-1.4l11-10c.1-.2.4-.3.6-.3z"/></symbol>

  <symbol id="arrow-top" viewBox="0 0 18 18"><path d="M15.7 7.3l-6-6c-.4-.4-1-.4-1.4 0l-6 6c-.4.4-.4 1 0 1.4.4.4 1 .4 1.4 0l4.3-4.3v11.6c0 .6.4 1 1 1s1-.4 1-1v-11.6l4.3 4.3c.2.2.4.3.7.3s.5-.1.7-.3c.4-.4.4-1 0-1.4z"/></symbol>

  <symbol id="play" viewBox="0 0 30 30"><path d="M7 30v-30l22 15z"/></symbol>

  <symbol id="chat" viewBox="0 0 18 18"><path d="M5,17c-0.2,0-0.3,0-0.4-0.1C4.2,16.7,4,16.4,4,16v-2H2c-1.1,0-2-0.9-2-2V3c0-1.1,0.9-2,2-2h14c1.1,0,2,0.9,2,2v9 c0,1.1-0.9,2-2,2H9.3l-3.7,2.8C5.4,16.9,5.2,17,5,17z M2,12h3.5C5.8,12,6,12.2,6,12.5V14l2.4-1.8C8.6,12.1,8.8,12,9,12h7V3H2V12z M13,7H5C4.4,7,4,6.6,4,6s0.4-1,1-1h8c0.6,0,1,0.4,1,1S13.6,7,13,7z M13,10H5c-0.6,0-1-0.4-1-1s0.4-1,1-1h8c0.6,0,1,0.4,1,1 S13.6,10,13,10z"/></symbol>

  <symbol id="mail" viewBox="0 0 18 18"><path d="M16 2h-14c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-10c0-1.1-.9-2-2-2zm0 2v.5l-7 4.3-7-4.4v-.4h14zm-14 10v-7.2l6.5 4c.1.1.3.2.5.2s.4-.1.5-.2l6.5-4v7.2h-14z"/></symbol>

  <symbol id="sound-on" viewBox="0 0 18 18"><path d="M8.5,0.1C8.1-0.1,7.7,0,7.4,0.2L3.7,3H2C0.9,3,0,3.9,0,5v6c0,1.1,0.9,2,2,2h1.7l3.7,2.8C7.6,15.9,7.8,16,8,16 c0.2,0,0.3,0,0.4-0.1C8.8,15.7,9,15.4,9,15V1C9,0.6,8.8,0.3,8.5,0.1z M7,13l-2.4-1.8C4.4,11.1,4.2,11,4,11l-2,0l0-6h2 c0.2,0,0.4-0.1,0.6-0.2L7,3V13z M11.7,9.9l0.7,1.9C13.9,11.2,15,9.7,15,8c0-1.7-1.1-3.2-2.7-3.8l-0.7,1.9C12.5,6.4,13,7.2,13,8C13,8.9,12.5,9.6,11.7,9.9z M12.2,1.1l-0.3,2C14.3,3.5,16,5.6,16,8s-1.8,4.5-4.2,4.9l0.3,2C15.6,14.3,18,11.4,18,8C18,4.6,15.6,1.7,12.2,1.1z"/></symbol>

  <symbol id="sound-off" viewBox="0 0 18 18"><path d="M15.9,8l1.8-1.8c0.4-0.4,0.4-1,0-1.4s-1-0.4-1.4,0l-1.8,1.8l-1.8-1.8c-0.4-0.4-1-0.4-1.4,0s-0.4,1,0,1.4L13.1,8l-1.8,1.8 c-0.4,0.4-0.4,1,0,1.4c0.2,0.2,0.5,0.3,0.7,0.3s0.5-0.1,0.7-0.3l1.8-1.8l1.8,1.8c0.2,0.2,0.5,0.3,0.7,0.3s0.5-0.1,0.7-0.3 c0.4-0.4,0.4-1,0-1.4L15.9,8z M8.5,0.1C8.1-0.1,7.7,0,7.4,0.2L3.7,3H2C0.9,3,0,3.9,0,5v6c0,1.1,0.9,2,2,2h1.7l3.7,2.8C7.6,15.9,7.8,16,8,16 c0.2,0,0.3,0,0.4-0.1C8.8,15.7,9,15.4,9,15V1C9,0.6,8.8,0.3,8.5,0.1z M7,13l-2.4-1.8C4.4,11.1,4.2,11,4,11l-2,0l0-6h2 c0.2,0,0.4-0.1,0.6-0.2L7,3V13z"/></symbol>

  <symbol id="youtube" viewBox="0 0 24 24"><path d="M23.6 6.3c-.3-1.2-1.4-2.2-2.6-2.3-3-.3-6-.3-9-.3s-6 0-9 .3c-1.2.1-2.3 1.1-2.6 2.3-.4 1.8-.4 3.8-.4 5.7 0 1.9 0 3.9.4 5.7.3 1.2 1.4 2.2 2.6 2.3 3 .3 6 .3 9 .3s6 0 9-.3c1.3-.1 2.3-1.1 2.6-2.4.4-1.7.4-3.7.4-5.6 0-1.9 0-3.9-.4-5.7zm-14.1 9v-6.6l6.5 3.3-6.5 3.3z"/></symbol>

</svg>
<?php */ ?>

<!-- Navigation -->
<nav class="side pole">
  <div class="navigation">
    <ul></ul>
  </div>
</nav>

<!-- Slide 1 (#10) -->
<section class="slide">
  <div class="content">
    <div class="container">
      <div class="wrap">
          <h1 class=""><?php echo lang('TITLE WHAT IS HUMAN SUPREMACISM') ?></h1>
          <br>
          <p class=""><span><strong><?php echo lang('WHAT IS HUMAN SUPREMACISM') ?></strong></span></p>

<?php /* ?>
        <div class="fix-7-12">
          <h1 class="ae-1"><?php echo lang('TITLE WHAT IS HUMAN SUPREMACISM') ?></h1>
          <br>
          <p class="ae-2"><span><?php echo lang('WHAT IS HUMAN SUPREMACISM') ?></span></p>
        </div>
<?php */ ?>

        <br>
        <br>
        <?php if ($lang != 'de') : ?><a href="de/<?php echo $urlAux ?>" class="button green">Deutsch</a><?php endif ?>
        <?php if ($lang != 'en') : ?><a href="en/<?php echo $urlAux ?>" class="button green">English</a><?php endif ?>
        <?php if ($lang != 'es') : ?><a href="es/<?php echo $urlAux ?>" class="button green">Espa&ntilde;ol</a><?php endif ?>
        <?php if ($lang != 'fr') : ?><a href="fr/<?php echo $urlAux ?>" class="button green">Fran&ccedil;ais</a><?php endif ?>
        <?php if ($lang != 'it') : ?><a href="it/<?php echo $urlAux ?>" class="button green">Italiano</a><?php endif ?>
        <?php if ($lang != 'cn') : ?><a href="cn/<?php echo $urlAux ?>" class="button button.shade button.big green" style="font-size:12.5px !important">中文</a><?php endif ?>

        <br>
        <br>
        <br>
        <br>
        <img src="imgs/scroll.png" alt="Scroll down" width="50" />

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/what-is-human-supremacism.jpg)"></div>
</section>

<!-- Video dontwatch.org -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE DO NOT WATCH') ?></h1>
          <br>
          <h2 class="ae-2"><span><?php echo lang('DO NOT WATCH') ?></span></h2>
          <br>
          <div style="width: 100%; height: 315">
	    <video controls width="90%" height="315" poster="imgs/dont-watch-thumbnail.png">
	      <source src="assets/video/video.mp4" type="video/mp4">
	      Your browser does not support the video tag. You can watch the video here : <a href="assets/video/video.mp4" target="_blank">Watch now</a>
	    </video>
            <?php //echo video('do not watch', '100%', 315) //, 560, 315 ?>
          </div>
	  <?php /* ?>
          <p class="ae-3">
            <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="100-1"><img class="wide" src="imgs/dont-watch-thumbnail.png" alt="<?php echo lang('TITLE DO NOT WATCH') ?>"/></div>
          </p>
	  <?php /*/ ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* ?>

<!-- Do Not Watch Popup Video -->
<div class="popup autoplay" data-popup-id="100-1">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">

          <div class="embedVideo popupContent">

            <!-- wrapper -->
            <div class="vplayer" data-v="cerPge0ZOtI">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

	    <!--
		 <iframe id='ivplayer' width='640' height='360' src='https://yewtu.be/embed/cerPge0ZOtI?t=7' style='border:none;'></iframe>


		 <video id="player_html5_api" class="vjs-tech" poster="https://embed.watchdominion.org/dont-watch/posters/default.png" data-poster="https://embed.watchdominion.org/dont-watch/posters/default.png" style="--vjs-color-main: #f00;" tabindex="-1" src="https://player.odycdn.com/content/claims/dontwatch/3fd968dbc216169d6e38846ef15aaa81a0471e36/dontwatch">
		 <script src="https://dontwatch.org/dist/wd-player.umd.js"></script>
		 <script>
		 wdplayer("#player", { color: "#f00", movie: "dont-watch" });
		 </script>
		 <source type="video/mp4" src="https://player.odycdn.com/content/claims/dontwatch/3fd968dbc216169d6e38846ef15aaa81a0471e36/dontwatch">
		 </video>
	    -->
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<?php */ ?>


<!-- Slide 2 (#75) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE WHO ARE THE VICTIMS') ?></h1>
          <p class="ae-2"><span><?php echo lang('WHO ARE THE VICTIMS') ?></span></p>
        </div>
        <div class="fix-12-12">
          <ul class="grid grid-75 masonry fixedSpaces ae-3">
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/cows.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT COWS') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/sheep.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT SHEEP') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/carcasses.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT PIGS') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/fish.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT FISH') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/chickens.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT CHICKENS') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/turkeys.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT TURKEYS') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/egg-industry.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT BABY CHICKENS') ?>"/>
            </li>
            <li class="col-3-12 col-tablet-1-3 col-phablet-1-2 col-phone-1-1">
              <img src="imgs/pigs.jpg" class="wide rounded margin-bottom-1" alt="<?php echo lang('ALT PIGS 2') ?>"/>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/manure-lagoons.png)"></div>
</section>

<?php /* ?>

<!-- Popup Gallery -->
<div class="popup animated" data-popup-id="75-1">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap spaces">

        <ul class="slider animated ae-1 fromAbove inlineBlock clickable popupContent disableSelect" data-slider-id="75-1" style="display: inline-block;">
          <li class="selected">
            <img src="imgs/cows.jpg" class="rounded" alt="<?php echo lang('ALT COWS') ?>"/>
          </li>
          <li>
            <img src="imgs/sheep.jpg" class="rounded" alt="<?php echo lang('ALT SHEEP') ?>"/>
          </li>
          <li>
            <img src="imgs/carcasses.jpg" class="rounded" alt="<?php echo lang('ALT PIGS') ?>"/>
          </li>
          <li>
            <img src="imgs/fish.jpg" class="rounded" alt="<?php echo lang('ALT FISH') ?>"/>
          </li>
          <li>
            <img src="imgs/chickens.jpg" class="rounded" alt="<?php echo lang('ALT CHICKENS') ?>"/>
          </li>
          <li>
            <img src="imgs/turkeys.jpg" class="rounded" alt="<?php echo lang('ALT TURKEYS') ?>"/>
          </li>
          <li>
            <img src="imgs/egg-industry.jpg" class="rounded" alt="<?php echo lang('ALT BABY CHICKENS') ?>"/>
          </li>
          <li>
            <img src="imgs/pigs.jpg" class="rounded" alt="<?php echo lang('ALT PIGS 2') ?>"/>
          </li>
        </ul>

      </div>
    </div>
  </div>
</div>
<?php /*/ ?>




<!-- Slide Question 1 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('DO I THINK ANIMAL ABUSE IS OK') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/cows.jpg)"></div>
</section>

<!-- Slide Question 2 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('WOULD I BE OK EXPLOITED') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/pigs.jpg)"></div>
</section>

<!-- Slide Question 3 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('IS THERE A WAY TO EXPLOIT ETHICALLY') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/chickens.jpg)"></div>
</section>

<!-- Slide Question 4 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('IS EATING ANIMALS NECESSARY') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/fish.jpg)"></div>
</section>

<!-- Slide Question 5 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('IS THERE A DIFFERENCE BETWEEN DOG AND PIG') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/bunnies.jpg)"></div>
</section>


<!-- Slide Question 6 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php // echo lang('ASK YOURSELF') ?></h1>
          <h2 class="ae-2"><span><?php echo lang('DOES IT JUSTIFY OTHER FORMS OF OPPRESSION') ?></span></h2>
          <br>
          <!-- <p class="ae-3"><span><?php echo lang('YES') ?> / <?php echo lang('NO') ?></span></p> -->
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/chained-monkey.jpg)"></div>
</section>

<!-- Slide Question 1 -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE DID YOU ANSWER NO') ?></h1>
          <br>
          <h2 class="ae-2"><span><?php echo lang('YOUR MORALS ARE VEGAN') ?></span></h2>
          <br>
          <p class="ae-3"><span><?php echo lang('JUST NEED TO ALIGN ACTIONS') ?></span></p>
        </div>
      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/dog-human-hug.jpg)"></div>
</section>


<!-- Slide 3 (#90) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE HOW TO OVERCOME IT') ?></h1>
          <p class="ae-2"><span><?php echo lang('HOW TO OVERCOME IT') ?></span></p>
        </div>
        <div class="fix-12-12 margin-top-3">
          <ul class="flex fixedSpaces later left">
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="90-2"><img class="wide" src="imgs/dominion-documentary-thumbnail.jpg" alt="<?php echo lang('ALT DOMINION') ?>"/></div> -->

              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('dominion') ?></div>

              <h3 class="ae-4"><?php echo lang('TITLE DOMINION') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('DOMINION') ?><br>&rightarrow; <a target="_blank" href="https://www.watchdominion.com/">www.WatchDominion.com</a></p></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="90-3"><img class="wide" src="imgs/eating-to-extinction-documentary-thumbnail.jpg" alt="<?php echo lang('ALT EATING TO EXTINCTION') ?>"/></div> -->

              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('eating our way to extinction') ?></div>

              <h3 class="ae-4"><?php echo lang('TITLE EATING TO EXTINCTION') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('EATING TO EXTINCTION') ?><br>&rightarrow; <a target="_blank" href="https://www.eating2extinction.com/">www.eating2extinction.com</a></p></div>
            </li>
<?php /* ?>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="90-3"><img class="wide" src="imgs/cowspiracy-documentary-thumbnail.jpg" alt="<?php echo lang('ALT COWSPIRACY') ?>"/></div>
              <h3 class="ae-4"><?php echo lang('TITLE COWSPIRACY') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('COWSPIRACY') ?><br>&rightarrow; <a target="_blank" href="https://www.cowspiracy.com/">www.Cowspiracy.com</a></p></div>
            </li>
<?php */ ?>

            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="90-4"><img class="wide" src="imgs/forks-over-knives-documentary-thumbnail.jpg" alt="<?php echo lang('ALT FORKS OVER KNIVES') ?>"/></div> -->
              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('forks over knives') ?></div>

              <h3 class="ae-4"><?php echo lang('TITLE FORKS OVER KNIVES') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('FORKS OVER KNIVES') ?><br>&rightarrow; <a target="_blank" href="https://www.forksoverknives.com/">www.ForksOverKnives.com</a></p></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="90-5"><img class="wide" src="imgs/the-game-changers-documentary-thumbnail.jpg" alt="<?php echo lang('ALT THE GAME CHANGERS') ?>"/></div> -->
              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('the game changers') ?></div>

              <h3 class="ae-4"><?php echo lang('TITLE THE GAME CHANGERS') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('THE GAME CHANGERS') ?><br>&rightarrow; <a target="_blank" href="https://www.gamechangersmovie.com/">www.GameChangersMovie.com</a></p></div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/wood.jpg)"></div>
</section>

<?php /* ?>
<!-- Dominion Popup Video -->
<div class="popup autoplay" data-popup-id="90-2">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/LQRAfJyEsko" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="LQRAfJyEsko">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Eating To Extinction Popup Video -->
<div class="popup autoplay" data-popup-id="90-3">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- wrapper -->
            <div class="vplayer" data-v="<?php echo $videos['eating our way to extinction'][$lang] ?>">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Cowspiracy Popup Video -->
<div class="popup autoplay" data-popup-id="90-3">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/nV04zyfLyN4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="nV04zyfLyN4">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Forks Over Knives Popup Video -->
<div class="popup autoplay" data-popup-id="90-4">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/ICDRYEpNYtI" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="ICDRYEpNYtI">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- The Game Changers Popup Video -->
<div class="popup autoplay" data-popup-id="90-5">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/ove9b16OeR4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="iSpglxHTJVM">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php */ ?>


<?php /* ?>
<!-- Slide 4 (#90) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE WHAT WOULD THEY SAY') ?></h1>
          <p class="ae-2"><span><?php echo lang('WHAT WOULD THEY SAY') ?></span></p>
        </div>
        <div class="fix-12-12 margin-top-3">
          <ul class="flex fixedSpaces later left">
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="91-1"><img class="wide" src="imgs/dairy-is-scary-thumbnail.jpg" alt="<?php echo lang('TITLE DAIRY IS SCARY') ?>"/></div>
              <h3 class="ae-4"><?php echo lang('TITLE DAIRY IS SCARY') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('DAIRY IS SCARY') ?></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="91-2"><img class="wide" src="imgs/james-aspey-thumbnail.jpg" alt="<?php echo lang('TITLE JAMES ASPEY') ?>"/></div>
              <h3 class="ae-4"><?php echo lang('TITLE JAMES ASPEY') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('JAMES ASPEY') ?></p></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="91-3"><img class="wide" src="imgs/earthling-ed-thumbnail.jpg" alt="<?php echo lang('TITLE EARTHLING ED') ?>"/></div>
              <h3 class="ae-4"><?php echo lang('TITLE EARTHLING ED') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('EARTHLING ED') ?></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-3" data-popup-id="91-4"><img class="wide" src="imgs/gary-yourofsky-thumbnail.jpg" alt="<?php echo lang('TITLE GARY YOUROFSKY') ?>"/></div>
              <h3 class="ae-4"><?php echo lang('TITLE GARY YOUROFSKY') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('GARY YOUROFSKY') ?></p></div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/wood.jpg)"></div>
</section>

<!-- Dairy is Scary Popup Video -->
<div class="popup autoplay" data-popup-id="91-1">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">

            <!-- <iframe src="https://www.youtube-nocookie.com/embed/UcN7SGGoCNI" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="UcN7SGGoCNI">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- James Aspey Popup Video -->
<div class="popup autoplay" data-popup-id="91-2">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/7BCIvrBZ1iQ" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="7BCIvrBZ1iQ">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Earthling Ed Popup Video -->
<div class="popup autoplay" data-popup-id="91-3">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/Z3u7hXpOm58" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="Z3u7hXpOm58">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Gary Yourofsky Popup Video -->
<div class="popup autoplay" data-popup-id="91-4">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/U5hGQDLprA8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="U5hGQDLprA8">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php */ ?>


<!-- Slide 3 (#90) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE WHAT CAN I DO') ?></h1>
          <p class="ae-2"><span><?php echo lang('WHAT CAN I DO 1') ?></span></p>
          <br>
          <p class="ae-3"><span><?php echo lang('WHAT CAN I DO 2') ?></span></p>
          <br>
          <p class="ae-4"><span><?php echo lang('WHAT CAN I DO 3') ?></span></p>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/individual-sky.jpg)"></div>
</section>

<!-- Slide 3 (#90) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('TITLE OK I AM IN') ?></h1>
          <p class="ae-2"><span><?php echo lang('OK I AM IN') ?></span> <img src="imgs/heart.png" alt="heart" width="20" /></p>
        </div>
        <div class="fix-12-12 margin-top-3">
          <ul class="flex fixedSpaces later left">
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-3">
              <a target="_blank" href="https://challenge22.com" class="box-74">
                <div class="thumbnail-74">
                  <img src="imgs/challenge22.png" class="wide" alt="<?php echo lang('TITLE CHALLENGE22') ?>"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class=""><?php echo lang('TITLE CHALLENGE22') ?></h3>
                    <p class="tiny opacity-6 cropBottom">
                    * <?php echo lang('CHALLENGE22 1') ?>
                    <br>
                    * <?php echo lang('CHALLENGE22 2') ?>
<?php /* ?>
                    <br>
                    * <?php echo lang('CHALLENGE22 3') ?>
<?php */ ?>
                    <br>
                    * <?php echo lang('CHALLENGE22 4') ?>
                    </p>
                  </div>
                </div>
              </a>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-6" data-popup-id="101-2"><img class="wide" src="imgs/mic-vegan-tips-for-new-vegans.jpg" alt="<?php echo lang('TITLE TIPS MIC VEGAN') ?>"/></div> -->
              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('tips mic vegan') ?></div>
              <h3 class="ae-6"><?php echo lang('TITLE TIPS MIC VEGAN') ?></h3>
              <div class="ae-7"><p class="tiny opacity-6"><?php echo lang('TIPS MIC VEGAN') ?></p></div>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-8">
              <a target="_blank" href="https://www.vegankit.com/" class="box-74">
                <div class="thumbnail-74">
                  <img src="imgs/vegan-starter-kit.png" class="wide" alt="Vegan Starter Kit"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class=""><?php echo lang('TITLE STARTER KIT') ?></h3>
                    <p class="tiny opacity-6 cropBottom">
                    * <?php echo lang('STARTER KIT 1') ?>
                    <br>
                    * <?php echo lang('STARTER KIT 2') ?>
                    <br>
                    <u>VeganKit.com</u>
                    </p>
                    <!-- https://vegkit.com/download/ -->
                  </div>
                </div>
              </a>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phone-1-1">
              <!-- <div class="button rounded empty margin-bottom-2 videoThumbnail noShadow popupTrigger ae-4" data-popup-id="101-1"><img class="wide" src="imgs/tips-to-go-stay-vegan-thumbnail.jpg" alt="<?php echo lang('TITLE TIPS TO STAY VEGAN') ?>"/></div> -->
              <div class="button rounded empty margin-bottom-2 noShadow ae-3"><?php echo video('tips stay vegan') ?></div>

              <h3 class="ae-4"><?php echo lang('TITLE TIPS TO STAY VEGAN') ?></h3>
              <div class="ae-5"><p class="tiny opacity-6"><?php echo lang('TIPS TO STAY VEGAN') ?></p></div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/wood.jpg)"></div>
</section>

<?php /* ?>
<!-- Tips to go and stay vegan Popup Video -->
<div class="popup autoplay" data-popup-id="101-1">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/hGFKEZXmMP8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="hGFKEZXmMP8">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Mic the Vegan : How to Go Vegan Popup Video -->
<div class="popup autoplay" data-popup-id="101-2">
  <div class="close"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#close"></use></svg></div>
  <div class="content">
    <div class="container">
      <div class="wrap">
        <div class="fix-10-12">
          <div class="embedVideo popupContent">
            <!-- <iframe src="https://www.youtube-nocookie.com/embed/j0EjlNIvd58" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->

            <!-- wrapper -->
            <div class="vplayer" data-v="j0EjlNIvd58">
              <!-- play btn -->
              <div class="plybtn"></div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php */ ?>

<!-- Slide 3 (#90) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1"><?php echo lang('THANK YOU') ?></h1>
          <p class="ae-2"><span></span></p>
        <br>
        <img src="imgs/heart.png" alt="heart" width="50" />
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(imgs/end-human-supremacism.jpg)"></div>
</section>


<?php /* ?>

<!-- Slide 4 (#74) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12 toCenter">
          <h1 class="ae-1">HUMAN SUPREMACISM WILL BE THE DEATH OF US</h1>
          <p class="ae-2"><span>Human supremacism is also destroying our environment and our future, as animal agriculture is the number 1 cause of environmental destruction and a leading cause of climate change. The United Nations and the scientific community have been warning us for decades that we must switch to a plant-based diet globally urgently</span></p>
        </div>
        <div class="fix-12-12">
          <ul class="grid grid-74 later equal margin-top-5">
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-3 fromCenter">
              <a target="_blank" href="#" class="box-74">
                <div class="thumbnail-74">
                  <img src="assets/img/gallery-74-1.jpg" class="wide" alt="Thumbnail"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class="">91% DEFORESTATION</h3>
                    <p class="tiny opacity-6 cropBottom">Clearing forests to grace cows and grow food for billions of animals is the number 1 cause the rainforests are being destroyed at a stagering speed</p>
                  </div>
                </div>
              </a>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-4 fromCenter">
              <a target="_blank" href="#" class="box-74">
                <div class="thumbnail-74">
                  <img src="assets/img/gallery-74-2.jpg" class="wide" alt="Thumbnail"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class="">CLIMATE CHANGE</h3>
                    <p class="tiny opacity-6 cropBottom">Animal agriculture is a leading cause of climate change (up to 87%), as the methane emitted by billions of cows is much worse than CO2 and tackling only fossil fuels won't stop global warming.</p>
                  </div>
                </div>
              </a>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-5 fromCenter">
              <a target="_blank" href="#" class="box-74">
                <div class="thumbnail-74">
                  <img src="assets/img/gallery-74-3.jpg" class="wide" alt="Thumbnail"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class="">WATER AND SOIL POLLUTION</h3>
                    <p class="tiny opacity-6 cropBottom">70 billions of land animals unnecessarily bred and fed every year create an enormous amount of manure that is polluting our rivers, soil and underground waters</p>
                  </div>
                </div>
              </a>
            </li>
            <li class="col-3-12 col-tablet-1-2 col-phablet-1-1 ae-5 fromCenter">
              <a target="_blank" href="#" class="box-74">
                <div class="thumbnail-74">
                  <img src="assets/img/gallery-74-4.jpg" class="wide" alt="Thumbnail"/>
                </div>
                <div class="name-74 equalElement table wide">
                  <div class="cell left top">
                    <h3 class="">RESOURCES WASTE</h3>
                    <p class="tiny opacity-6 cropBottom">Animal agriculture uses 80% of all the agriculture land but produces only 18% of the calories human eat. It also requires many times more water and grain than plant foods. It's a complete waste of vital resources</p>
                  </div>
                </div>
              </a>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(assets/img/background/img-74.jpg)"></div>
</section>

<!-- Slide 5 (#57) -->
<section class="slide fade-6 kenBurns">
  <div class="content">
    <div class="container">
      <div class="wrap">

        <div class="fix-10-12">
          <h1 class="fix-9-12 huge ae-1">Quitting human supremacism is easy, healthy, and rewarding</h1>

          <ul class="grid equal fixedSpaces margin-top-3">
            <li class="col-4-12 ae-3">
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">FREE FULL SUPPORT FOR 22 DAYS</h6>
                <p class="tiny"><a  href="https://challenge22.com">Free 22 days vegan challenge</a></p>
              </div>
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">California Studio</h6>
                <p class="tiny"><a  href="#">312 Richhy Street, Los Angeles, 90026</a></p>
              </div>
            </li>
            <li class="col-4-12 ae-4">
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">Generatal Engquires</h6>
                <p class="tiny"><a  href="mailto:#">general@gmail.com</a></p>
              </div>
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">Questions</h6>
                <p class="tiny"><a  href="mailto:#">questions@gmail.com</a></p>
              </div>
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">Partnership</h6>
                <p class="tiny"><a  href="mailto:#">partners@gmail.com</a></p>
              </div>
            </li>
            <li class="col-4-12 ae-5">
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">Our blog</h6>
                <p class="tiny"><a  href="#">Trend Breakdown: New Ways to Use the Hamburger Icon</a></p>
              </div>
              <div class="fix-3-12 equalElement">
                <h6 class="uppercase opacity-4 margin-top-3 margin-bottom-2">Stay in touch</h6>
                <ul class="social-circles">
                  <li><a class="social-googlePlus" href="#"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#googlePlus"></use></svg></a></li>
                  <li><a class="social-behance" href="#"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#behance"></use></svg></a></li>
                  <li><a class="social-dribbble" href="#"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#dribbble"></use></svg></a></li>
                  <li><a class="social-instagram" href="#"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#instagram"></use></svg></a></li>
                  <li><a class="social-medium" href="#"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#medium"></use></svg></a></li>
                </ul>
              </div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>
  <div class="background" style="background-image:url(assets/img/background/img-56.jpg)"></div>
</section>

<!-- Panel Bottom #13 -->
<nav class="panel bottom lastSlideOnly">
  <div class="sections">
    <div class="center">
      <ul class="menu crop">
        <li><a target="_blank" href="http://facebook.com/designmodo" target="_blank"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#facebook"></use></svg></a></li>
        <li><a target="_blank" href="http://twitter.com/designmodo" target="_blank"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#twitter"></use></svg></a></li>
        <li><a target="_blank" href="http://instagram.com/designmodo" target="_blank"><svg><use xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#instagram"></use></svg></a></li>
      </ul>
    </div>
  </div>
</nav>

<?php */ ?>

<!-- Loading Progress Bar -->
<div class="progress-bar blue"></div>

<?php /* ?>

<script type="text/javascript">
  ( function() {

      var vplayer= document.querySelectorAll( ".vplayer" );

      for (var i = 0; i < vplayer.length; i++) {
          console.log(vplayer[i].dataset.v);
//          var source = "https://img.youtube.com/vi/"+ vplayer[i].dataset.v +"/sddefault.jpg";
          // var source = "imgs/"+ vplayer[i].dataset.p;
          // console.log(source);

          // image.src = source;
          // image.addEventListener( "load", function() {
          //     vplayer[ i ].appendChild( image );
          // }( i ) );

          vplayer[i].addEventListener( "click", function() {

              // var image = new Image();
              // image.src = 'imgs/loading.gif';
              // this.appendChild( image );
              // this.innerHTML = "Loading";

              console.log('CLICK ' + this.dataset.v);
              var iframe = document.createElement( "iframe" );
              iframe.setAttribute( "allowfullscreen", "" );
              iframe.setAttribute( "frameborder", "0" );

              if (this.dataset.v == 'cerPge0ZOtI' || this.dataset.v == 'ICDRYEpNYtI' || this.dataset.v == 'LQRAfJyEsko') { // Don't watch, Forks over knives, Dominion
                iframe.setAttribute( "src", "https://yewtu.be/embed/"+ this.dataset.v +"?rel=0&showinfo=0&autoplay=1" );
              } else {
                iframe.setAttribute( "src", "https://www.youtube-nocookie.com/embed/"+ this.dataset.v +"?rel=0&showinfo=0&autoplay=1" );
              }

              this.appendChild( iframe );
          } );
      };

  } )();


</script>
<?php */ ?>



	<!-- jQuery 3.3.1 -->
	<script src="js/jquery.min.js"></script>

	<!-- Compressed Scripts -->
	<script src="js/slides.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
  $(".videoImg").on("click", function(){
    alert('duh!');
    this.html('LOADING ...');
  });
});

</script>


</body>
</html>
