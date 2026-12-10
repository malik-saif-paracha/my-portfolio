<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
$currentUser = current_user();
if ($currentUser === null) {
    redirect_to(app_path('auth/welcome.php'));
}
$portfolioNotice = take_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#071513">
  <meta name="description" content="Muhammad Saif Paracha is a computer science undergraduate exploring practical software, AI-driven architectural planning, and visual design.">
  <meta property="og:title" content="Muhammad Saif Paracha — Software, AI & Design">
  <meta property="og:description" content="A portfolio of software projects, applied AI, and creative work by Muhammad Saif Paracha.">
  <meta property="og:type" content="website">
  <title>Muhammad Saif Paracha — Software, AI &amp; Design</title>
  <style>
    :root {
      color-scheme: dark;
      --paper: #071513;
      --paper-deep: #0c211d;
      --ink: #edf5f0;
      --muted: #a7bbb2;
      --line: rgba(183, 218, 203, .16);
      --rose: #42c997;
      --rose-dark: #9de2c6;
      --coral: #e8c68b;
      --lilac: #64dfd1;
      --sage: #70ce9e;
      --card: rgba(13, 30, 26, .8);
      --serif: "Iowan Old Style", "Palatino Linotype", "Book Antiqua", Georgia, serif;
      --sans: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
      --ease: cubic-bezier(.22, 1, .36, 1);
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
    body {
      margin: 0;
      overflow-x: hidden;
      background:
        radial-gradient(ellipse at 86% 9%, rgba(255, 97, 174, .12), transparent 28rem),
        radial-gradient(ellipse at 8% 38%, rgba(82, 223, 255, .08), transparent 32rem),
        var(--paper);
      color: var(--ink);
      font-family: var(--sans);
      -webkit-font-smoothing: antialiased;
    }
    a { color: inherit; text-decoration: none; }
    button, a { font: inherit; }
    button { color: inherit; }
    img, svg { display: block; max-width: 100%; }
    ::selection { background: rgba(66, 201, 151, .34); color: #f5fbf7; }
    :focus-visible { outline: 3px solid var(--rose); outline-offset: 4px; }

    .skip-link {
      position: fixed;
      top: .75rem;
      left: .75rem;
      z-index: 100;
      padding: .8rem 1rem;
      border-radius: 999px;
      background: var(--ink);
      color: white;
      transform: translateY(-160%);
    }
    .skip-link:focus { transform: translateY(0); }
    .progress-track {
      position: fixed;
      inset: 0 0 auto;
      z-index: 50;
      height: 3px;
      pointer-events: none;
    }
    .progress-bar {
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, var(--rose), var(--coral), var(--lilac));
      transform: scaleX(0);
      transform-origin: left;
      will-change: transform;
    }

    .site-header {
      position: absolute;
      top: 0;
      left: 0;
      z-index: 20;
      display: flex;
      width: 100%;
      min-height: 76px;
      align-items: center;
      justify-content: space-between;
      padding: 1.15rem clamp(1.25rem, 5vw, 5rem);
    }
    .wordmark { display: inline-flex; align-items: center; gap: .7rem; }
    .wordmark-mark {
      display: grid;
      width: 36px;
      height: 36px;
      place-items: center;
      border: 1px solid rgba(195, 60, 104, .28);
      border-radius: 50%;
      color: var(--rose-dark);
      font-family: var(--serif);
      font-size: .88rem;
    }
    .wordmark-name { font-size: .75rem; font-weight: 750; letter-spacing: .08em; text-transform: uppercase; }
    .header-right { display: flex; align-items: center; gap: clamp(1.2rem, 3vw, 2.5rem); }
    .nav-links { display: flex; align-items: center; gap: clamp(.9rem, 2.2vw, 1.8rem); }
    .nav-links a, .header-contact {
      color: var(--muted);
      font-size: .74rem;
      transition: color .25s ease;
    }
    .nav-links a:hover, .nav-links a[aria-current="location"] { color: var(--rose-dark); }
    .header-contact { color: var(--ink); }
    .menu-toggle {
      display: none;
      width: 42px;
      height: 42px;
      border: 1px solid var(--line);
      border-radius: 50%;
      background: rgba(255, 255, 255, .7);
    }

    .hero {
      position: relative;
      display: grid;
      min-height: min(850px, 100svh);
      align-items: center;
      padding: 8.5rem clamp(1.25rem, 9vw, 9rem) 4rem;
      isolation: isolate;
    }
    .photo-slot img {
      position: absolute;
      inset: 0;
      z-index: -2;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .9s var(--ease), filter .9s var(--ease);
    }
    .photo-slot:hover img { transform: scale(1.045); filter: saturate(1.08); }
    .photo-slot figcaption {
      position: relative;
      z-index: 1;
      padding: .8rem;
      border: 1px solid rgba(202, 196, 255, .16);
      border-radius: 12px;
      background: linear-gradient(110deg, rgba(10, 12, 24, .82), rgba(17, 15, 34, .58));
      backdrop-filter: blur(12px);
    }
    .hero::before {
      position: absolute;
      inset: 0;
      z-index: -2;
      background-image: radial-gradient(rgba(33, 27, 34, .12) .7px, transparent .7px);
      background-size: 19px 19px;
      content: "";
      opacity: .16;
      mask-image: linear-gradient(to bottom, black, transparent 76%);
    }
    .hero-watermark {
      position: absolute;
      top: 15%;
      left: 50%;
      z-index: -1;
      color: rgba(33, 27, 34, .045);
      font-size: clamp(7rem, 21vw, 19rem);
      font-weight: 850;
      letter-spacing: -.105em;
      line-height: .8;
      white-space: nowrap;
      user-select: none;
      transform: translateX(-51%);
    }
    .hero-watermark span { display: inline-block; animation: letter-in 1s var(--ease) both; animation-delay: calc(var(--i) * 55ms + 120ms); }
    @keyframes letter-in {
      from { opacity: 0; transform: translateY(28px) rotate(3deg); }
      to { opacity: 1; transform: translateY(0) rotate(0); }
    }
    .hero-meta {
      position: absolute;
      top: 24%;
      left: clamp(1.25rem, 5vw, 5rem);
      display: grid;
      gap: .35rem;
      color: var(--muted);
      font-size: .7rem;
      line-height: 1.5;
    }
    .hero-meta.right { right: clamp(1.25rem, 5vw, 5rem); left: auto; text-align: right; }
    .hero-meta strong { color: var(--ink); font-size: .64rem; letter-spacing: .15em; text-transform: uppercase; }
    .hero-content {
      display: grid;
      width: min(1160px, 100%);
      grid-template-columns: minmax(0, 1.08fr) minmax(300px, .82fr);
      align-items: center;
      gap: clamp(2.5rem, 8vw, 8rem);
      margin: 4.5rem auto 0;
    }
    .hero-copy { position: relative; z-index: 2; max-width: 650px; }
    .eyebrow, .section-kicker {
      margin: 0 0 1rem;
      color: var(--rose-dark);
      font-size: .66rem;
      font-weight: 750;
      letter-spacing: .17em;
      text-transform: uppercase;
    }
    .eyebrow { display: flex; align-items: center; gap: .65rem; }
    .eyebrow::before { width: 28px; height: 1px; background: currentColor; content: ""; }
    h1, h2, h3, p { margin-top: 0; }
    h1 {
      max-width: 720px;
      margin-bottom: 1.15rem;
      font-family: var(--serif);
      font-size: clamp(3.2rem, 7.3vw, 7rem);
      font-weight: 400;
      letter-spacing: -.07em;
      line-height: .92;
    }
    h1 em, .contact-heading em { color: var(--rose-dark); font-weight: 400; }
    .hero-intro { max-width: 520px; margin-bottom: 1.6rem; color: var(--muted); font-size: clamp(.98rem, 1.5vw, 1.13rem); line-height: 1.8; }
    .hero-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .8rem; }
    .button {
      display: inline-flex;
      min-height: 47px;
      align-items: center;
      justify-content: center;
      gap: .65rem;
      padding: .75rem 1.15rem;
      border: 1px solid var(--ink);
      border-radius: 999px;
      background: var(--ink);
      color: white;
      font-size: .74rem;
      transition: transform .3s var(--ease), background .25s ease, color .25s ease, border-color .25s ease;
    }
    .button:hover { transform: translateY(-3px); background: transparent; color: var(--ink); }
    .button.secondary { border-color: var(--line); background: transparent; color: var(--ink); }
    .button.secondary:hover { border-color: var(--ink); }
    .focus-line { display: flex; align-items: center; gap: .7rem; margin-top: 2.1rem; color: var(--muted); font-size: .7rem; }
    .focus-line::before { width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; background: var(--sage); box-shadow: 0 0 0 4px rgba(145, 161, 142, .16); content: ""; }
    .focus-line b { color: var(--ink); font-weight: 650; }

    .hero-visual {
      position: relative;
      width: min(100%, 410px);
      justify-self: center;
      perspective: 900px;
    }
    .orbit {
      position: absolute;
      inset: 8% -10% -3%;
      z-index: -1;
      border: 1px solid rgba(195, 60, 104, .2);
      border-radius: 48% 52% 54% 46%;
      transform: rotate(-17deg);
      animation: orbit 18s linear infinite;
    }
    .orbit::before, .orbit::after {
      position: absolute;
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--rose);
      content: "";
      box-shadow: 0 0 20px rgba(195, 60, 104, .3);
    }
    .orbit::before { top: 10%; left: 21%; }
    .orbit::after { right: 12%; bottom: 20%; width: 6px; height: 6px; background: var(--lilac); }
    @keyframes orbit { to { transform: rotate(343deg); } }
    .portrait-glow {
      position: absolute;
      inset: 16% -16% -10%;
      z-index: -2;
      border-radius: 50%;
      background: radial-gradient(ellipse, rgba(237, 138, 131, .35), rgba(237, 138, 131, 0) 69%);
      filter: blur(20px);
      animation: breathe 6s ease-in-out infinite alternate;
    }
    @keyframes breathe { to { transform: scale(1.08); opacity: .75; } }
    .portrait-frame {
      position: relative;
      overflow: hidden;
      aspect-ratio: .79;
      border: 8px solid rgba(255, 255, 255, .82);
      border-radius: 48% 48% 22px 22px;
      background: linear-gradient(145deg, #dedbd2, #c8c0b5);
      box-shadow: 0 28px 80px rgba(65, 53, 47, .16), 0 2px 6px rgba(33, 27, 34, .06);
      transform: rotate(1.5deg);
      transition: transform .7s var(--ease);
    }
    .hero-visual:hover .portrait-frame { transform: rotate(0) translateY(-4px); }
    .portrait-frame img { width: 100%; height: 100%; object-fit: cover; object-position: center 30%; }
    .hero-visual[data-reveal] .portrait-frame img { transform: scale(1.08); transition: transform 1.15s var(--ease), clip-path 1s var(--ease); }
    .hero-visual[data-reveal].revealed .portrait-frame img { transform: scale(1); }
    .portrait-label {
      position: absolute;
      right: -1rem;
      bottom: 1.4rem;
      display: flex;
      align-items: center;
      gap: .55rem;
      padding: .7rem .85rem;
      border: 1px solid rgba(33, 27, 34, .07);
      border-radius: 999px;
      background: rgba(255, 255, 255, .9);
      box-shadow: 0 10px 32px rgba(33, 27, 34, .12);
      font-size: .65rem;
      backdrop-filter: blur(10px);
      animation: label-float 4s ease-in-out infinite;
    }
    @keyframes label-float { 50% { transform: translateY(-5px); } }
    .portrait-label span { color: var(--rose-dark); }
    .plan-chip {
      position: absolute;
      top: 12%;
      left: -3rem;
      display: flex;
      align-items: center;
      gap: .55rem;
      padding: .65rem .8rem;
      border: 1px solid rgba(33, 27, 34, .08);
      border-radius: 12px;
      background: rgba(255, 255, 255, .82);
      box-shadow: 0 12px 35px rgba(33, 27, 34, .09);
      color: var(--muted);
      font-size: .63rem;
      backdrop-filter: blur(10px);
      animation: label-float 5s ease-in-out infinite reverse;
    }
    .plan-chip b { color: var(--rose-dark); font-size: .68rem; }
    .scroll-cue { position: absolute; right: clamp(1.25rem, 5vw, 5rem); bottom: 1.5rem; color: var(--muted); font-size: .62rem; letter-spacing: .12em; text-transform: uppercase; writing-mode: vertical-rl; }

    .section { padding: clamp(5.5rem, 10vw, 9rem) clamp(1.25rem, 9vw, 9rem); }
    .section-inner { width: min(1160px, 100%); margin: 0 auto; }
    .section-heading {
      display: flex;
      align-items: end;
      justify-content: space-between;
      gap: 2rem;
      margin-bottom: 2.8rem;
    }
    .section-heading h2 {
      max-width: 650px;
      margin: 0;
      font-family: var(--serif);
      font-size: clamp(2.7rem, 5vw, 5rem);
      font-weight: 400;
      letter-spacing: -.06em;
      line-height: .98;
    }
    .section-heading > p { max-width: 360px; margin: 0 0 .25rem; color: var(--muted); font-size: .84rem; line-height: 1.75; }
    .section-kicker { margin-bottom: .85rem; }

    .about-section { padding-top: 2.5rem; }
    .about-panel {
      display: grid;
      grid-template-columns: .8fr 1.2fr;
      gap: clamp(2rem, 8vw, 7rem);
      padding: clamp(1.6rem, 4vw, 3.2rem);
      border: 1px solid var(--line);
      border-radius: 24px;
      background: rgba(255, 255, 255, .55);
      box-shadow: 0 22px 70px rgba(54, 38, 48, .035);
    }
    .about-aside { display: flex; flex-direction: column; justify-content: space-between; gap: 2rem; }
    .about-aside h2 { max-width: 410px; margin: 0; font-family: var(--serif); font-size: clamp(2.3rem, 4.3vw, 4rem); font-weight: 400; letter-spacing: -.06em; line-height: 1.02; }
    .about-aside h2 em { color: var(--rose-dark); }
    .about-mark { color: var(--rose-dark); font-family: var(--serif); font-size: 4rem; line-height: 1; }
    .about-copy { align-self: center; }
    .about-copy p { margin-bottom: 1rem; color: var(--muted); font-size: .9rem; line-height: 1.85; }
    .about-copy p:last-child { margin-bottom: 0; }
    .focus-tags { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.5rem; }
    .focus-tags span { padding: .55rem .75rem; border: 1px solid rgba(195, 60, 104, .16); border-radius: 999px; background: rgba(255, 255, 255, .65); color: #675a62; font-size: .65rem; }

    .skills-section { background: var(--paper-deep); }
    .skill-groups { display: grid; grid-template-columns: repeat(3, 1fr); gap: .85rem; }
    .skill-card {
      min-height: 220px;
      padding: 1.35rem;
      border: 1px solid rgba(33, 27, 34, .09);
      border-radius: 18px;
      background: rgba(255, 255, 255, .63);
      transition: transform .45s var(--ease), border-color .3s ease, box-shadow .3s ease;
    }
    .skill-card:hover { transform: translateY(-6px); border-color: rgba(195, 60, 104, .35); box-shadow: 0 16px 40px rgba(65, 45, 54, .08); }
    .skill-index { color: var(--rose-dark); font-family: var(--serif); font-size: .95rem; }
    .skill-card h3 { margin: 1.4rem 0 .8rem; font-family: var(--serif); font-size: 1.35rem; font-weight: 400; letter-spacing: -.025em; }
    .skill-card p { margin: 0; color: var(--muted); font-size: .76rem; line-height: 1.8; }
    .skill-pills { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: .9rem; }
    .skill-pills span { padding: .42rem .58rem; border-radius: 999px; background: rgba(33, 27, 34, .055); color: #625962; font-size: .62rem; }

    .projects-section { position: relative; }
    .project-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2rem 1.3rem; }
    .project-card {
      min-width: 0;
      overflow: hidden;
      border: 1px solid rgba(33, 27, 34, .1);
      border-radius: 20px;
      background: var(--card);
      box-shadow: 0 16px 48px rgba(54, 38, 48, .045);
      transition: transform .5s var(--ease), box-shadow .35s ease, border-color .35s ease;
    }
    .project-card:hover { transform: translateY(-6px); border-color: rgba(195, 60, 104, .3); box-shadow: 0 22px 55px rgba(54, 38, 48, .09); }
    .project-card.featured { grid-column: 1 / -1; display: grid; grid-template-columns: 1.05fr .95fr; }
    .project-art {
      position: relative;
      display: grid;
      min-height: 250px;
      overflow: hidden;
      place-items: center;
      background: #e8e4e6;
      isolation: isolate;
    }
    .project-card:not(.featured) .project-art { min-height: 230px; }
    .project-art::before {
      position: absolute;
      inset: 0;
      z-index: -1;
      background: radial-gradient(ellipse at 20% 75%, rgba(145, 161, 142, .22), transparent 43%), radial-gradient(ellipse at 80% 16%, rgba(237, 138, 131, .2), transparent 45%);
      content: "";
    }
    .project-art--planforge { min-height: 440px; background-color: #ede8e4; }
    .plan-canvas {
      position: relative;
      display: grid;
      width: min(76%, 390px);
      aspect-ratio: 1.12;
      place-items: center;
      border: 1px solid rgba(72, 81, 76, .13);
      border-radius: 14px;
      background-color: rgba(250, 248, 243, .82);
      background-image: linear-gradient(rgba(61, 90, 75, .075) 1px, transparent 1px), linear-gradient(90deg, rgba(61, 90, 75, .075) 1px, transparent 1px);
      background-size: 18px 18px;
      box-shadow: 0 24px 60px rgba(50, 56, 49, .12);
      transform: rotate(-3deg);
      transition: transform .7s var(--ease);
    }
    .project-card:hover .plan-canvas { transform: rotate(0) translateY(-5px); }
    .plan-canvas svg { width: 82%; filter: drop-shadow(0 8px 8px rgba(43, 62, 49, .08)); }
    .plan-note {
      position: absolute;
      right: 8%;
      bottom: 13%;
      padding: .65rem .8rem;
      border: 1px solid rgba(33, 27, 34, .08);
      border-radius: 10px;
      background: rgba(255, 255, 255, .88);
      box-shadow: 0 8px 24px rgba(33, 27, 34, .09);
      color: var(--muted);
      font-size: .58rem;
    }
    .plan-note b { display: block; margin-bottom: .15rem; color: var(--ink); font-size: .66rem; }
    .art-label { position: absolute; top: 1rem; left: 1rem; color: rgba(33, 27, 34, .55); font-size: .59rem; letter-spacing: .13em; text-transform: uppercase; }
    .project-art--banking { background: linear-gradient(145deg, #e5e0eb, #d6d3de); }
    .bank-window {
      width: 74%;
      overflow: hidden;
      border: 1px solid rgba(33, 27, 34, .1);
      border-radius: 13px;
      background: rgba(255, 255, 255, .82);
      box-shadow: 0 20px 50px rgba(43, 35, 54, .12);
      transform: rotate(2deg);
      transition: transform .7s var(--ease);
    }
    .project-card:hover .bank-window { transform: rotate(0) translateY(-4px); }
    .bank-top { display: flex; justify-content: space-between; padding: .8rem 1rem; border-bottom: 1px solid var(--line); color: var(--muted); font-size: .58rem; }
    .bank-top b { color: var(--rose-dark); }
    .bank-balance { padding: 1rem; }
    .bank-balance small, .bank-activity small { display: block; margin-bottom: .3rem; color: var(--muted); font-size: .53rem; }
    .bank-balance strong { font-family: var(--serif); font-size: 1.6rem; font-weight: 400; letter-spacing: -.04em; }
    .bank-actions { display: flex; gap: .45rem; padding: 0 1rem .85rem; }
    .bank-actions span { padding: .42rem .55rem; border-radius: 6px; background: rgba(195, 60, 104, .09); color: var(--rose-dark); font-size: .52rem; }
    .bank-activity { display: flex; justify-content: space-between; padding: .7rem 1rem; border-top: 1px solid var(--line); font-size: .58rem; }
    .bank-activity small { margin: 0; }
    .project-art--shop { background: linear-gradient(145deg, #eee4df, #d9e3dc); }
    .shop-window {
      position: relative;
      width: 75%;
      padding: .8rem;
      border: 1px solid rgba(33, 27, 34, .09);
      border-radius: 13px;
      background: rgba(255, 255, 255, .85);
      box-shadow: 0 20px 48px rgba(43, 35, 54, .11);
      transform: rotate(-2deg);
      transition: transform .7s var(--ease);
    }
    .project-card:hover .shop-window { transform: rotate(0) translateY(-4px); }
    .shop-nav { display: flex; align-items: center; justify-content: space-between; padding: .25rem .3rem .7rem; color: var(--muted); font-size: .52rem; }
    .shop-nav b { color: var(--ink); font-size: .62rem; letter-spacing: .07em; }
    .shop-products { display: grid; grid-template-columns: repeat(3, 1fr); gap: .45rem; }
    .shop-product { min-width: 0; }
    .product-shape { display: grid; aspect-ratio: .85; place-items: center; overflow: hidden; border-radius: 7px; background: #e8d4cd; }
    .product-shape::before { width: 45%; height: 56%; border-radius: 48% 48% 12% 12%; background: linear-gradient(145deg, #b55c64, #d48782); box-shadow: 0 8px 13px rgba(93, 52, 59, .18); content: ""; }
    .shop-product:nth-child(2) .product-shape { background: #dce5dc; }
    .shop-product:nth-child(2) .product-shape::before { width: 55%; height: 42%; border-radius: 50%; background: linear-gradient(145deg, #879a88, #b0bc9d); }
    .shop-product:nth-child(3) .product-shape { background: #e3ddec; }
    .shop-product:nth-child(3) .product-shape::before { width: 40%; height: 52%; border-radius: 10px 10px 5px 5px; background: linear-gradient(145deg, #8b759d, #bba8cb); }
    .shop-product small { display: block; overflow: hidden; margin-top: .4rem; color: var(--muted); font-size: .48rem; text-overflow: ellipsis; white-space: nowrap; }
    .project-copy { padding: clamp(1.3rem, 3vw, 2.2rem); }
    .project-card.featured .project-copy { align-self: center; }
    .project-topline { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .55rem; margin-bottom: .85rem; }
    .project-index { color: var(--rose-dark); font-family: var(--serif); font-size: .82rem; }
    .status {
      padding: .38rem .58rem;
      border: 1px solid rgba(33, 27, 34, .1);
      border-radius: 999px;
      color: #68616a;
      font-size: .58rem;
      letter-spacing: .04em;
      white-space: nowrap;
    }
    .status.ongoing { border-color: rgba(145, 161, 142, .55); background: rgba(145, 161, 142, .13); color: #53664f; }
    .project-copy h3 { margin: 0 0 .55rem; font-family: var(--serif); font-size: clamp(1.45rem, 2.4vw, 2.15rem); font-weight: 400; letter-spacing: -.045em; line-height: 1.05; }
    .project-description { margin-bottom: .9rem; color: var(--muted); font-size: .78rem; line-height: 1.75; }
    .project-tags { display: flex; flex-wrap: wrap; gap: .4rem; margin: 0 0 1rem; }
    .project-tags span { padding: .4rem .57rem; border-radius: 999px; background: rgba(33, 27, 34, .055); color: #625962; font-size: .58rem; }
    .project-details { border-top: 1px solid var(--line); }
    .project-details summary { width: fit-content; padding: .8rem 0 0; color: var(--rose-dark); cursor: pointer; font-size: .67rem; list-style: none; }
    .project-details summary::-webkit-details-marker { display: none; }
    .project-details summary::after { margin-left: .4rem; content: "+"; }
    .project-details[open] summary::after { content: "−"; }
    .project-details ul { display: grid; gap: .5rem; margin: .8rem 0 0; padding: 0; color: var(--muted); font-size: .68rem; line-height: 1.6; list-style: none; }
    .project-details li { display: grid; grid-template-columns: 12px 1fr; gap: .35rem; }
    .project-details li::before { color: var(--rose); content: "↗"; }

    .ideas-section { background: #e9e5e4; }
    .idea-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: .85rem; }
    .idea-card {
      display: flex;
      min-height: 165px;
      flex-direction: column;
      justify-content: space-between;
      padding: 1.25rem;
      border: 1px solid rgba(33, 27, 34, .1);
      border-radius: 16px;
      background: rgba(255, 255, 255, .5);
      transition: transform .4s var(--ease), background .3s ease;
    }
    .idea-card:hover { transform: translateY(-5px); background: rgba(255, 255, 255, .82); }
    .idea-label { color: var(--rose-dark); font-size: .59rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .idea-card h3 { max-width: 400px; margin: 1rem 0 .45rem; font-family: var(--serif); font-size: 1.28rem; font-weight: 400; letter-spacing: -.025em; }
    .idea-card p { margin: 0; color: var(--muted); font-size: .7rem; line-height: 1.7; }

    .experience-section { background: var(--paper); }
    .timeline { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .timeline-card {
      position: relative;
      padding: 1.35rem 1.35rem 1.35rem 1.55rem;
      border: 1px solid var(--line);
      border-radius: 16px;
      background: rgba(255, 255, 255, .58);
    }
    .timeline-card::before { position: absolute; top: 1.65rem; left: 0; width: 3px; height: 28px; border-radius: 0 4px 4px 0; background: linear-gradient(var(--rose), var(--coral)); content: ""; }
    .timeline-date { display: block; margin-bottom: .65rem; color: var(--rose-dark); font-size: .62rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .timeline-card h3 { margin: 0 0 .25rem; font-family: var(--serif); font-size: 1.25rem; font-weight: 400; letter-spacing: -.025em; }
    .timeline-org { display: block; margin-bottom: .75rem; color: var(--muted); font-size: .7rem; }
    .timeline-card p { margin: 0; color: #67606a; font-size: .72rem; line-height: 1.75; }

    .education-section { background: var(--paper-deep); }
    .education-grid { display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: .8rem; }
    .education-card {
      min-height: 190px;
      padding: 1.25rem;
      border: 1px solid rgba(33, 27, 34, .09);
      border-radius: 16px;
      background: rgba(255, 255, 255, .64);
    }
    .education-date { display: block; margin-bottom: 1rem; color: var(--rose-dark); font-size: .62rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .education-card h3 { margin: 0 0 .45rem; font-family: var(--serif); font-size: 1.18rem; font-weight: 400; line-height: 1.2; }
    .education-card p { margin: 0; color: var(--muted); font-size: .69rem; line-height: 1.7; }
    .certification {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 1rem;
      padding: 1rem 1.2rem;
      border: 1px solid rgba(195, 60, 104, .18);
      border-radius: 14px;
      background: rgba(255, 255, 255, .48);
    }
    .certification-mark { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 12px; background: rgba(195, 60, 104, .1); color: var(--rose-dark); font-family: var(--serif); font-size: 1.15rem; }
    .certification strong { display: block; margin-bottom: .18rem; font-size: .72rem; }
    .certification span { color: var(--muted); font-size: .65rem; }

    .contact-section { position: relative; overflow: hidden; }
    .contact-section::after {
      position: absolute;
      right: -8rem;
      bottom: -13rem;
      width: 34rem;
      height: 34rem;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(237, 138, 131, .19), transparent 68%);
      content: "";
      pointer-events: none;
    }
    .contact-layout { position: relative; display: grid; grid-template-columns: 1fr 1fr; align-items: end; gap: 3rem; isolation: isolate; }
    .contact-layout::before {
      position: absolute;
      top: -3rem;
      right: 12%;
      z-index: 0;
      width: 13rem;
      aspect-ratio: 1;
      border: 1px solid rgba(126, 201, 255, .18);
      border-radius: 50%;
      background: radial-gradient(circle, rgba(174, 98, 255, .16), rgba(82, 223, 255, .05) 42%, transparent 70%);
      box-shadow: inset 0 0 44px rgba(114, 110, 255, .08), 0 0 70px rgba(82, 223, 255, .08);
      content: "";
      pointer-events: none;
      animation: contact-orbit 16s ease-in-out infinite alternate;
    }
    .contact-layout > * { position: relative; z-index: 1; }
    @keyframes contact-orbit { to { transform: translate3d(0, -14px, 0) rotate(12deg) scale(1.04); } }
    .contact-heading { max-width: 620px; margin: 0; font-family: var(--serif); font-size: clamp(3rem, 6vw, 6.2rem); font-weight: 400; letter-spacing: -.065em; line-height: .94; }
    .contact-intro { max-width: 430px; margin: 1.1rem 0 0; color: var(--muted); font-size: .8rem; line-height: 1.75; }
    .contact-list { display: grid; grid-template-columns: 1fr 1fr; gap: .65rem; }
    .contact-card {
      display: flex;
      min-height: 110px;
      flex-direction: column;
      align-items: flex-start;
      justify-content: space-between;
      padding: 1rem;
      border: 1px solid var(--line);
      border-radius: 15px;
      background: rgba(255, 255, 255, .68);
      text-align: left;
      transition: transform .35s var(--ease), border-color .3s ease;
    }
    .contact-card:hover { transform: translateY(-4px); border-color: rgba(195, 60, 104, .38); }
    .contact-label { color: var(--rose-dark); font-size: .59rem; letter-spacing: .12em; text-transform: uppercase; }
    .contact-value { color: var(--ink); font-size: .72rem; overflow-wrap: anywhere; }
    .contact-note { color: var(--muted); font-size: .58rem; }
    .site-footer {
      display: flex;
      justify-content: space-between;
      gap: 1rem;
      padding: 1.35rem clamp(1.25rem, 9vw, 9rem);
      border-top: 1px solid var(--line);
      color: var(--muted);
      font-size: .63rem;
    }

    .js [data-reveal] { opacity: 0; transform: translateY(22px); transition: opacity .75s var(--ease), transform .75s var(--ease); }
    .js [data-reveal].revealed { opacity: 1; transform: translateY(0); }
    [data-delay="1"] { transition-delay: 80ms; }
    [data-delay="2"] { transition-delay: 150ms; }
    [data-delay="3"] { transition-delay: 220ms; }
    [data-delay="4"] { transition-delay: 290ms; }
    [data-delay="5"] { transition-delay: 360ms; }
    .toast {
      position: fixed;
      right: 1.2rem;
      bottom: 1.2rem;
      z-index: 60;
      padding: .75rem 1rem;
      border-radius: 999px;
      background: var(--ink);
      color: white;
      font-size: .7rem;
      opacity: 0;
      pointer-events: none;
      transform: translateY(8px);
      transition: opacity .25s ease, transform .25s var(--ease);
    }
    .toast.show { opacity: 1; transform: translateY(0); }

    @media (max-width: 900px) {
      .hero { min-height: 790px; padding-top: 9rem; }
      .hero-content { grid-template-columns: minmax(0, 1fr) minmax(240px, .75fr); gap: 2rem; }
      .hero-meta { top: 17%; }
      .hero-meta.right { top: 17%; }
      .project-art--planforge { min-height: 370px; }
      .about-panel { grid-template-columns: .7fr 1.3fr; gap: 2rem; }
      .skill-groups { grid-template-columns: 1fr 1fr; }
      .skill-card:last-child { grid-column: 1 / -1; min-height: 180px; }
      .education-grid { grid-template-columns: 1fr 1fr; }
      .education-card:first-child { grid-column: 1 / -1; min-height: 155px; }
    }
    @media (max-width: 640px) {
      html { scroll-padding-top: 4.5rem; }
      .site-header { min-height: 68px; padding: .8rem 1.15rem; }
      .wordmark-name { font-size: .66rem; }
      .header-right { gap: .65rem; }
      .header-contact { display: none; }
      .menu-toggle { display: grid; place-items: center; }
      .nav-links {
        position: absolute;
        top: calc(100% - .2rem);
        right: 1rem;
        left: 1rem;
        display: none;
        align-items: stretch;
        gap: 0;
        padding: .45rem;
        border: 1px solid var(--line);
        border-radius: 16px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 14px 40px rgba(33, 27, 34, .1);
        backdrop-filter: blur(12px);
      }
      .nav-links[data-open="true"] { display: flex; flex-direction: column; }
      .nav-links a { padding: .85rem .75rem; border-radius: 10px; font-size: .76rem; }
      .nav-links a:hover { background: rgba(195, 60, 104, .06); }
      .hero { min-height: 0; padding: 6.5rem 1.25rem 4.5rem; }
      .hero-watermark { top: 14%; font-size: 20vw; }
      .hero-meta { position: relative; top: auto; left: auto; margin-bottom: .65rem; font-size: .63rem; }
      .hero-meta.right { position: absolute; top: 6.7rem; right: 1.25rem; max-width: 130px; }
      .hero-content { grid-template-columns: 1fr; gap: 1.2rem; margin-top: 1.2rem; }
      .hero-copy { order: 1; }
      .hero-visual { order: 0; width: min(58%, 270px); margin: .8rem 0 0 auto; }
      .orbit { inset: 8% 0 -3%; animation: none; transform: none; }
      .portrait-glow { inset: 16% 0 -10%; }
      .hero-intro { font-size: .92rem; }
      h1 { font-size: clamp(3.3rem, 14.5vw, 5.3rem); }
      .plan-chip { left: -2.2rem; }
      .portrait-label { right: -.8rem; }
      .scroll-cue { display: none; }
      .section { padding: 5rem 1.25rem; }
      .section-heading { align-items: flex-start; flex-direction: column; gap: .9rem; margin-bottom: 2rem; }
      .section-heading > p { font-size: .78rem; }
      .about-section { padding-top: 1.5rem; }
      .about-panel { grid-template-columns: 1fr; gap: 1.6rem; padding: 1.35rem; }
      .about-aside { flex-direction: row; align-items: end; }
      .about-mark { font-size: 3rem; }
      .about-copy p { font-size: .82rem; }
      .skill-groups { grid-template-columns: 1fr; gap: .65rem; }
      .skill-card, .skill-card:last-child { grid-column: auto; min-height: 0; padding: 1.15rem; }
      .skill-card h3 { margin-top: .9rem; }
      .project-grid { grid-template-columns: 1fr; gap: 1rem; }
      .project-card.featured { grid-column: auto; grid-template-columns: 1fr; }
      .project-art--planforge { min-height: 290px; }
      .project-card:not(.featured) .project-art { min-height: 210px; }
      .plan-canvas { width: min(72%, 330px); }
      .project-copy { padding: 1.25rem; }
      .idea-grid, .timeline { grid-template-columns: 1fr; gap: .65rem; }
      .idea-card { min-height: 145px; }
      .education-grid { grid-template-columns: 1fr 1fr; gap: .6rem; }
      .education-card { min-height: 180px; padding: 1rem; }
      .education-card:first-child { min-height: 160px; }
      .education-card h3 { font-size: 1.05rem; }
      .certification { align-items: flex-start; }
      .contact-layout { grid-template-columns: 1fr; gap: 2rem; }
      .contact-list { gap: .5rem; }
      .contact-card { min-height: 100px; padding: .8rem; }
      .site-footer { flex-direction: column; padding: 1.2rem 1.25rem; }
    }
    @media (max-width: 370px) {
      .contact-list, .education-grid { grid-template-columns: 1fr; }
      .education-card:first-child { grid-column: auto; }
      .hero-actions { align-items: stretch; flex-direction: column; }
      .hero-actions .button { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
      .js [data-reveal] { opacity: 1; transform: none; }
    }

    .site-header { border-bottom: 1px solid rgba(180, 174, 231, .08); }
    .wordmark-mark { border-color: rgba(82, 223, 255, .4); color: var(--lilac); box-shadow: inset 0 0 18px rgba(82, 223, 255, .08); }
    .wordmark-name { color: #eeebf7; }
    .nav-links a, .header-contact { color: #aaa9bd; }
    .nav-links a:hover, .nav-links a[aria-current="location"], .header-contact:hover { color: var(--lilac); }
    .menu-toggle { border-color: var(--line); background: rgba(20, 22, 39, .85); color: var(--ink); }

    .hero {
      overflow: hidden;
      background:
        radial-gradient(ellipse at 74% 40%, rgba(86, 64, 177, .2), transparent 34rem),
        radial-gradient(ellipse at 22% 88%, rgba(16, 158, 194, .1), transparent 31rem),
        linear-gradient(132deg, #080910 15%, #0c0d19 62%, #101022);
    }
    .hero::before {
      background-image: linear-gradient(rgba(138, 126, 201, .09) 1px, transparent 1px), linear-gradient(90deg, rgba(138, 126, 201, .09) 1px, transparent 1px);
      background-size: 46px 46px;
      opacity: .24;
      mask-image: radial-gradient(ellipse at 66% 45%, black, transparent 68%);
    }
    .hero::after {
      position: absolute;
      top: 16%;
      right: -12rem;
      z-index: -1;
      width: 35rem;
      height: 35rem;
      border: 1px solid rgba(82, 223, 255, .14);
      border-radius: 50%;
      box-shadow: 0 0 90px rgba(129, 83, 255, .12), inset 0 0 70px rgba(82, 223, 255, .07);
      content: "";
      animation: hero-ring 20s linear infinite;
    }
    @keyframes hero-ring { to { transform: rotate(360deg) scale(1.05); } }
    .hero-watermark { color: rgba(224, 218, 255, .045); }
    .hero-meta, .scroll-cue { color: #9291a6; }
    .hero-meta strong { color: #e8e5f4; }
    .eyebrow, .section-kicker { color: var(--lilac); }
    .hero-copy { text-shadow: 0 6px 40px rgba(0, 0, 0, .28); }
    .hero-title-word { display: inline-block; overflow: hidden; vertical-align: bottom; padding-bottom: .07em; }
    .hero-title-word > span { display: inline-block; animation: word-rise .95s var(--ease) both; animation-delay: var(--word-delay, 0ms); }
    @keyframes word-rise {
      from { opacity: 0; filter: blur(12px); transform: translateY(110%) rotateX(-35deg); }
      to { opacity: 1; filter: blur(0); transform: translateY(0) rotateX(0); }
    }
    h1 { color: #f5f2ff; }
    h1 em, .contact-heading em {
      background: linear-gradient(105deg, #65e9ff 0%, #ba8aff 48%, #ff70ba 100%);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      filter: drop-shadow(0 0 24px rgba(177, 115, 255, .22));
    }
    h1 em > span { background: linear-gradient(105deg, #65e9ff 0%, #ba8aff 48%, #ff70ba 100%); background-clip: text; -webkit-background-clip: text; color: transparent; }
    .portrait-frame[data-tilt] { transform: perspective(1000px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg)); transition: transform .45s var(--ease); }
    .hero-intro, .section-heading > p { color: #aaa8bd; }
    .focus-line { color: #aaa8bd; }
    .focus-line b { color: #f2effa; }
    .focus-line::before { background: var(--sage); box-shadow: 0 0 16px rgba(100, 230, 193, .7); }
    .button {
      border-color: transparent;
      background: linear-gradient(110deg, #7757ef, #b85bdb 57%, #e84c9d);
      box-shadow: 0 8px 26px rgba(137, 83, 226, .22);
      color: #fff;
    }
    .button:hover { border-color: rgba(137, 218, 255, .65); background: rgba(21, 22, 40, .9); color: #fff; box-shadow: 0 0 24px rgba(101, 218, 255, .18); }
    .button.secondary { border-color: rgba(184, 176, 226, .25); background: rgba(18, 19, 34, .6); color: #e6e2f2; box-shadow: none; }
    .button.secondary:hover { border-color: var(--lilac); color: #fff; }
    .portrait-glow { background: radial-gradient(ellipse, rgba(158, 91, 255, .3), rgba(56, 205, 255, .12) 42%, transparent 72%); }
    .portrait-frame { border-color: rgba(189, 170, 255, .65); background: #101222; box-shadow: 0 28px 80px rgba(0, 0, 0, .45), 0 0 42px rgba(121, 86, 255, .18); }
    .orbit { border-color: rgba(82, 223, 255, .42); }
    .orbit::before { background: var(--lilac); box-shadow: 0 0 20px rgba(82, 223, 255, .68); }
    .orbit::after { background: var(--coral); }
    .portrait-label, .plan-chip {
      border-color: rgba(174, 165, 230, .2);
      background: rgba(13, 15, 30, .88);
      box-shadow: 0 12px 35px rgba(0, 0, 0, .35), inset 0 0 18px rgba(82, 223, 255, .05);
      color: #d7d4e5;
    }
    .portrait-label span, .plan-chip b { color: var(--lilac); }

    .section { position: relative; overflow: hidden; perspective: 1400px; }
    .section::before {
      position: absolute;
      top: 0;
      right: 9%;
      left: 9%;
      height: 1px;
      background: linear-gradient(90deg, transparent, rgba(113, 104, 189, .28), transparent);
      content: "";
      pointer-events: none;
    }
    .section-inner { position: relative; z-index: 1; transform-style: preserve-3d; }
    .about-section {
      background: radial-gradient(ellipse at 16% 55%, rgba(40, 91, 140, .15), transparent 34rem), #0b0d17;
    }
    .about-panel {
      grid-template-columns: .72fr 1.15fr .8fr;
      align-items: center;
      border-color: rgba(104, 201, 255, .17);
      background: linear-gradient(125deg, rgba(16, 20, 38, .92), rgba(18, 17, 35, .9));
      box-shadow: 0 24px 80px rgba(0, 0, 0, .28), inset 0 1px rgba(255, 255, 255, .035);
    }
    .about-aside h2, .section-heading h2, .contact-heading { color: #f3f0fb; }
    .about-aside h2 em { color: var(--lilac); }
    .about-mark { color: var(--lilac); }
    .about-copy p { color: #b7b4c8; }
    .focus-tags span { border-color: rgba(82, 223, 255, .18); background: rgba(34, 52, 77, .35); color: #c9c7d9; }
    .photo-slot {
      position: relative;
      display: flex;
      min-height: 270px;
      flex-direction: column;
      justify-content: flex-end;
      overflow: hidden;
      padding: 1rem;
      border: 1px solid rgba(103, 226, 255, .26);
      border-radius: 19px;
      background: linear-gradient(155deg, rgba(48, 47, 91, .72), rgba(12, 35, 57, .8) 53%, rgba(44, 18, 57, .78));
      box-shadow: inset 0 0 60px rgba(99, 144, 255, .1), 0 18px 50px rgba(0, 0, 0, .24);
      isolation: isolate;
    }
    .photo-slot::before {
      position: absolute;
      inset: -35%;
      z-index: -1;
      background: conic-gradient(from 25deg, transparent, rgba(89, 226, 255, .18), transparent 32%, rgba(190, 96, 255, .16), transparent 66%);
      content: "";
      animation: photo-orbit 18s linear infinite;
    }
    @keyframes photo-orbit { to { transform: rotate(360deg); } }
    .photo-slot::after {
      position: absolute;
      inset: 12%;
      z-index: -1;
      border: 1px dashed rgba(160, 190, 255, .28);
      border-radius: 50% 45% 48% 52%;
      content: "";
      transform: rotate(-15deg);
    }
    .photo-slot-label { color: #84eaff; font-size: .58rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .photo-slot strong { display: block; margin-top: .5rem; color: #f4f1ff; font-family: var(--serif); font-size: 1.2rem; font-weight: 400; }
    .photo-slot small { margin-top: .25rem; color: #b8b5cc; font-size: .64rem; }

    .skills-section {
      background: radial-gradient(ellipse at 78% 20%, rgba(66, 104, 220, .16), transparent 34rem), linear-gradient(130deg, #101323, #0b1020 54%, #111126);
    }
    .skill-card, .education-card {
      border-color: rgba(130, 130, 206, .19);
      background: linear-gradient(145deg, rgba(26, 29, 52, .9), rgba(17, 19, 36, .86));
      box-shadow: 0 16px 42px rgba(0, 0, 0, .2), inset 0 1px rgba(255, 255, 255, .035);
      color: #eeebf8;
    }
    .skill-card:hover, .education-card:hover { border-color: rgba(94, 224, 255, .52); box-shadow: 0 18px 48px rgba(0, 0, 0, .3), 0 0 30px rgba(82, 223, 255, .1); }
    .skill-index, .education-date { color: #75e7ff; }
    .skill-card h3, .education-card h3 { color: #f4f1fb; }
    .skill-card p, .education-card p { color: #aaa8bd; }
    .skill-pills span, .project-tags span {
      border: 1px solid rgba(149, 140, 206, .18);
      background: rgba(83, 79, 132, .18);
      color: #d0cde0;
    }
    .projects-section {
      background: radial-gradient(ellipse at 95% 44%, rgba(40, 162, 193, .08), transparent 34rem), #080a12;
    }
    .project-card, .research-card {
      border-color: rgba(147, 139, 206, .18);
      background: linear-gradient(145deg, rgba(21, 24, 42, .94), rgba(14, 16, 31, .94));
      box-shadow: 0 22px 65px rgba(0, 0, 0, .25), inset 0 1px rgba(255, 255, 255, .035);
    }
    .project-card:hover, .research-card:hover {
      border-color: rgba(97, 222, 255, .45);
      box-shadow: 0 24px 70px rgba(0, 0, 0, .35), 0 0 32px rgba(94, 114, 255, .12);
    }
    .project-art { background-color: #11152a; }
    .project-art::before {
      background: radial-gradient(ellipse at 20% 75%, rgba(68, 229, 229, .18), transparent 43%), radial-gradient(ellipse at 80% 16%, rgba(180, 93, 255, .23), transparent 48%), linear-gradient(135deg, #111528, #1a1432);
    }
    .project-art--banking { background: linear-gradient(145deg, #11182a, #1b1530); }
    .project-art--shop { background: linear-gradient(145deg, #14202c, #1d1630); }
    .project-art--planforge { background-color: #0c1622; }
    .plan-canvas {
      border-color: rgba(89, 221, 255, .32);
      background-color: rgba(10, 20, 32, .91);
      background-image: linear-gradient(rgba(82, 223, 255, .08) 1px, transparent 1px), linear-gradient(90deg, rgba(82, 223, 255, .08) 1px, transparent 1px);
      box-shadow: 0 24px 60px rgba(0, 0, 0, .42), 0 0 26px rgba(64, 207, 255, .1);
    }
    .plan-canvas svg rect { fill: #0c1a28; }
    .plan-canvas svg text { fill: #a4d8e6 !important; }
    .plan-canvas svg [stroke="#455747"] { stroke: #9cecff; }
    .plan-canvas svg [stroke="#89a08b"] { stroke: #65cfcb; }
    .plan-canvas svg [stroke="#d9857e"] { stroke: #e89cff; }
    .plan-canvas svg [stroke="#e9b5ad"] { stroke: #529cc0; }
    .plan-canvas svg [fill="#dbe4d9"] { fill: #183544; }
    .plan-canvas svg [stroke="#829581"] { stroke: #73d8cb; }
    .plan-canvas svg [stroke="#c33c68"] { stroke: #ff78c4; }
    .plan-canvas svg [fill="#9f294f"] { fill: #ff9de1; }
    .plan-note, .bank-window, .shop-window {
      border-color: rgba(156, 149, 216, .22);
      background: rgba(14, 17, 34, .91);
      box-shadow: 0 18px 50px rgba(0, 0, 0, .42), inset 0 1px rgba(255, 255, 255, .04);
      color: #b4b1c7;
    }
    .plan-note b, .bank-balance strong, .shop-nav b { color: #f2efff; }
    .art-label { color: #b7bbd3; }
    .bank-top, .bank-activity { border-color: rgba(170, 163, 220, .16); color: #b5b2ca; }
    .bank-top b { color: #74e6ff; }
    .bank-balance small, .bank-activity small, .shop-nav, .shop-product small { color: #aaa8bd; }
    .bank-actions span { background: rgba(174, 101, 255, .16); color: #cfb3ff; }
    .shop-window { color: #e9e6f4; }
    .project-index { color: #83e9ff; }
    .status { border-color: rgba(180, 172, 219, .22); color: #bbb8cc; }
    .status.ongoing { border-color: rgba(100, 230, 193, .4); background: rgba(100, 230, 193, .09); color: #84efcf; }
    .project-copy h3 { color: #f4f1fb; }
    .project-description { color: #aeacbf; }
    .project-details { border-color: rgba(180, 172, 219, .16); }
    .project-details summary { color: #80e7ff; }
    .project-details ul { color: #b5b2c7; }
    .project-details li::before { color: #a77cff; }

    .ideas-section {
      background: radial-gradient(ellipse at 78% 22%, rgba(157, 69, 218, .16), transparent 35rem), linear-gradient(135deg, #120e21, #10101b 58%, #17102a);
    }
    .ideas-lab { position: relative; }
    .ideas-lab::before {
      position: absolute;
      top: 8%;
      right: -9%;
      width: 22rem;
      height: 22rem;
      border: 1px solid rgba(171, 107, 255, .14);
      border-radius: 50%;
      box-shadow: 0 0 70px rgba(147, 87, 255, .08), inset 0 0 50px rgba(82, 223, 255, .05);
      content: "";
      pointer-events: none;
      animation: lab-orbit 24s linear infinite;
    }
    @keyframes lab-orbit { to { transform: rotate(360deg); } }
    .research-grid { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .85rem; }
    .research-card {
      position: relative;
      min-height: 220px;
      padding: 1.15rem;
      overflow: hidden;
      border-radius: 17px;
      transition: transform .45s var(--ease), border-color .3s ease, box-shadow .3s ease;
      transform-style: preserve-3d;
    }
    .research-card::after {
      position: absolute;
      top: -4rem;
      right: -4rem;
      width: 9rem;
      height: 9rem;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(88, 214, 255, .16), transparent 68%);
      content: "";
      pointer-events: none;
    }
    .research-card h3 { margin: 1.15rem 0 .45rem; color: #f2efff; font-family: var(--serif); font-size: 1.2rem; font-weight: 400; letter-spacing: -.025em; }
    .research-card p { margin: 0; color: #b3b0c5; font-size: .69rem; line-height: 1.7; }
    .research-icon { display: grid; width: 36px; height: 36px; place-items: center; border: 1px solid rgba(88, 222, 255, .32); border-radius: 11px; background: rgba(73, 142, 197, .12); color: #76eaff; font-family: var(--serif); font-size: 1.05rem; }
    .research-status { color: #d3a9ff; font-size: .55rem; font-weight: 700; letter-spacing: .11em; text-transform: uppercase; }
    .research-scope { display: block; margin-top: .65rem; color: #85dff0; font-size: .59rem; line-height: 1.6; }
    .research-note { position: relative; z-index: 1; margin: 1.1rem 0 0; color: #aaa7bb; font-size: .68rem; line-height: 1.7; }
    .ideas-section .section-heading, .leadership-section .section-heading { position: relative; z-index: 1; }
    .idea-grid { position: relative; z-index: 1; }
    .idea-card {
      border-color: rgba(183, 124, 255, .22);
      background: linear-gradient(135deg, rgba(30, 21, 48, .82), rgba(16, 23, 39, .82));
    }
    .idea-card:hover { background: linear-gradient(135deg, rgba(44, 29, 69, .92), rgba(17, 32, 52, .9)); }
    .idea-label { color: #d19bff; }
    .idea-card h3 { color: #f4f0ff; }
    .idea-card p { color: #b2aec3; }

    .experience-section { background: linear-gradient(120deg, #0b121d, #0d101c 65%, #111226); }
    .timeline { position: relative; gap: .9rem; }
    .timeline::before {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 1px;
      background: linear-gradient(180deg, transparent, rgba(82, 223, 255, .5), rgba(171, 107, 255, .38), transparent);
      content: "";
    }
    .timeline-card {
      border-color: rgba(108, 175, 226, .19);
      background: linear-gradient(145deg, rgba(20, 30, 48, .88), rgba(13, 18, 31, .88));
      box-shadow: 0 16px 40px rgba(0, 0, 0, .22), inset 0 1px rgba(255, 255, 255, .035);
    }
    .timeline-card::before { background: linear-gradient(var(--lilac), var(--coral)); box-shadow: 0 0 13px rgba(82, 223, 255, .48); }
    .timeline-date { color: #79e7ff; }
    .timeline-card h3 { color: #f3f0fb; }
    .timeline-org { color: #bbb8cb; }
    .timeline-card p { color: #b2afc2; }
    .timeline-status { display: inline-flex; margin-top: .8rem; padding: .38rem .55rem; border: 1px solid rgba(119, 227, 197, .28); border-radius: 999px; background: rgba(100, 230, 193, .08); color: #91efd4; font-size: .56rem; letter-spacing: .04em; }
    .education-section { background: radial-gradient(ellipse at 84% 30%, rgba(150, 73, 217, .13), transparent 34rem), #100e1b; }
    .education-card { border-color: rgba(169, 132, 229, .2); }
    .courses-section { background: #0b1018; }
    .course-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .85rem; }
    .course-card {
      position: relative;
      min-height: 175px;
      padding: 1.4rem;
      overflow: hidden;
      border: 1px solid rgba(100, 230, 193, .22);
      border-radius: 17px;
      background: linear-gradient(135deg, rgba(15, 42, 44, .75), rgba(16, 23, 40, .9));
      box-shadow: inset 0 1px rgba(255, 255, 255, .04);
    }
    .course-card::after { position: absolute; right: -2rem; bottom: -5rem; width: 12rem; height: 12rem; border: 1px solid rgba(100, 230, 193, .16); border-radius: 50%; box-shadow: 0 0 35px rgba(100, 230, 193, .09); content: ""; }
    .course-type { color: #78ebd0; font-size: .58rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
    .course-card h3 { margin: .8rem 0 .35rem; color: #f3f1fa; font-family: var(--serif); font-size: 1.35rem; font-weight: 400; }
    .course-card p { max-width: 470px; margin: 0; color: #b5b4c6; font-size: .72rem; line-height: 1.7; }
    .certifications-section { background: linear-gradient(132deg, #11101e, #0a0c15 60%, #111525); }
    .certification {
      border-color: rgba(171, 107, 255, .25);
      background: linear-gradient(125deg, rgba(35, 23, 54, .66), rgba(17, 20, 37, .82));
    }
    .certification-mark { background: rgba(171, 107, 255, .18); color: #d8b7ff; }
    .certification strong { color: #f1edfc; }
    .certification span { color: #b4b0c5; }

    .leadership-section {
      background: radial-gradient(ellipse at 12% 72%, rgba(23, 177, 204, .12), transparent 34rem), linear-gradient(110deg, #08141c, #0e1120 58%, #121020);
    }
    .leadership-layout { display: grid; grid-template-columns: 1.2fr .8fr; align-items: stretch; gap: 1.25rem; }
    .leadership-grid { position: relative; display: grid; grid-template-columns: 1fr; gap: .65rem; padding-left: 1.25rem; }
    .leadership-photos { position: relative; display: grid; height: min(440px, 40vw); min-height: 340px; grid-template-columns: 1fr .82fr; align-items: center; gap: .7rem; perspective: 1100px; }
    .leadership-photo {
      position: relative;
      min-width: 0;
      height: min(440px, 100%);
      overflow: hidden;
      border: 1px solid rgba(103, 226, 255, .3);
      border-radius: 48% 48% 18px 18px;
      background: #101222;
      box-shadow: 0 22px 55px rgba(0, 0, 0, .35), 0 0 28px rgba(82, 223, 255, .1);
      isolation: isolate;
    }
    .leadership-photo--secondary { height: min(340px, 82%); margin-top: 3rem; border-radius: 18px 18px 48% 48%; }
    .leadership-photo img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; }
    .leadership-photo figcaption {
      position: absolute;
      right: .6rem;
      bottom: .6rem;
      left: .6rem;
      padding: .6rem;
      border: 1px solid rgba(202, 196, 255, .16);
      border-radius: 10px;
      background: rgba(10, 12, 24, .78);
      color: #e9e5f7;
      font-size: .6rem;
      backdrop-filter: blur(12px);
    }
    .leadership-grid::before { position: absolute; top: .4rem; bottom: .4rem; left: .35rem; width: 1px; background: linear-gradient(180deg, transparent, rgba(82, 223, 255, .55), rgba(171, 107, 255, .42), transparent); content: ""; }
    .leadership-card {
      position: relative;
      padding: 1.05rem 1.15rem 1.05rem 1.4rem;
      border: 1px solid rgba(88, 224, 255, .18);
      border-radius: 14px;
      background: linear-gradient(120deg, rgba(15, 31, 45, .85), rgba(15, 18, 34, .78));
      transition: transform .4s var(--ease), border-color .3s ease, box-shadow .3s ease;
    }
    .leadership-card::before { position: absolute; top: 1.25rem; bottom: auto; left: -1.15rem; width: 8px; height: 8px; border: 1px solid #81eaff; border-radius: 50%; background: #0c1520; box-shadow: 0 0 12px rgba(82, 223, 255, .5); content: ""; }
    .leadership-card h3 { margin: .42rem 0 .35rem; color: #f3f0fb; font-family: var(--serif); font-size: 1.2rem; font-weight: 400; }
    .leadership-card p { margin: 0; color: #b6b5c8; font-size: .69rem; line-height: 1.7; }
    .leadership-card .research-status { color: #7fe6f5; }
    .leadership-card:hover { border-color: rgba(92, 231, 255, .42); box-shadow: 0 14px 35px rgba(0, 0, 0, .25), 0 0 24px rgba(72, 196, 255, .08); }

    .contact-section {
      background:
        radial-gradient(ellipse at 15% 80%, rgba(82, 223, 255, .12), transparent 30rem),
        radial-gradient(ellipse at 85% 25%, rgba(226, 69, 174, .16), transparent 31rem),
        linear-gradient(125deg, #100e1c, #0c101b 58%, #160e21);
    }
    .contact-section::after { background: radial-gradient(circle, rgba(171, 107, 255, .22), rgba(82, 223, 255, .06) 34%, transparent 68%); }
    .contact-intro { color: #b6b2c6; }
    .contact-card {
      border-color: rgba(189, 157, 242, .2);
      background: linear-gradient(145deg, rgba(27, 24, 45, .87), rgba(17, 19, 34, .9));
      box-shadow: inset 0 1px rgba(255, 255, 255, .04);
    }
    .contact-card:hover { border-color: rgba(91, 227, 255, .5); box-shadow: 0 14px 34px rgba(0, 0, 0, .25), 0 0 28px rgba(91, 227, 255, .1); }
    .contact-label { color: #cf9aff; }
    .contact-value { color: #f0edfa; }
    .contact-note { color: #aaa7bc; }
    .site-footer { border-color: rgba(180, 174, 231, .13); background: #080910; color: #9996aa; }
    .site-footer a:hover { color: var(--lilac); }
    .toast { border: 1px solid rgba(150, 133, 216, .22); background: #19172a; color: #f5f2ff; box-shadow: 0 10px 35px rgba(0, 0, 0, .35); }

    .js [data-reveal] {
      transform: perspective(1100px) rotateX(6deg) translateY(30px) scale(.985);
      filter: blur(7px);
      transition: opacity .85s var(--ease), transform .85s var(--ease), filter .85s var(--ease);
      transform-origin: 50% 0;
    }
    .js [data-reveal].revealed { transform: perspective(1100px) rotateX(0) translateY(0) scale(1); filter: blur(0); }
    .js .hero-visual[data-reveal] { transform: perspective(1100px) translate3d(0, -13vh, 160px) rotateX(-15deg) rotateZ(-3deg) scale(.84); }
    .js .hero-visual[data-reveal] .portrait-frame img { clip-path: inset(0 0 100% 0 round 48% 48% 22px 22px); }
    .js .hero-visual[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateX(0) rotateZ(0) scale(1); transition: opacity .95s var(--ease), transform 1.1s var(--ease), filter .85s var(--ease); }
    .js .hero-visual[data-reveal].revealed .portrait-frame img { clip-path: inset(0 round 0); }
    .js .about-photo-slot[data-reveal] { transform: perspective(1100px) translate3d(-12vw, 0, 100px) rotateY(18deg) rotateZ(-4deg); }
    .js .about-photo-slot[data-reveal] img { clip-path: inset(0 100% 0 0 round 48% 18px 18px 18px); transition: transform .9s var(--ease), filter .9s var(--ease), clip-path .9s var(--ease); }
    .js .about-photo-slot[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateY(0) rotateZ(0); }
    .js .about-photo-slot[data-reveal].revealed img { clip-path: inset(0 round 19px); }
    .js .about-copy[data-reveal] { transform: perspective(1100px) translate3d(6vw, 16px, -50px) rotateY(-6deg); }
    .js .about-copy[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateY(0); }
    .js .leadership-photo[data-reveal] { transform: perspective(1100px) translate3d(-7vw, 7vh, 120px) rotateY(16deg) rotateZ(-5deg); }
    .js .leadership-photo[data-reveal] img { clip-path: polygon(20% 0, 100% 0, 100% 100%, 0 100%); transition: clip-path .9s var(--ease); }
    .js .leadership-photo--secondary[data-reveal] { transform: perspective(1100px) translate3d(7vw, -6vh, 150px) rotateY(-16deg) rotateZ(5deg); }
    .js .leadership-photo--secondary[data-reveal] img { clip-path: polygon(0 0, 100% 0, 80% 100%, 0 100%); }
    .js .leadership-photo[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg)) rotateZ(0) scale(1); }
    .js .leadership-photo[data-reveal].revealed img { clip-path: inset(0 round 18px); }
    .js .skill-card[data-reveal] { transform: perspective(1100px) translate3d(0, 48px, -100px) rotateX(-14deg) scale(.94); }
    .js .skill-card[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateX(0) scale(1); }
    .js .project-card[data-reveal] { transform: perspective(1200px) translate3d(0, 55px, -150px) rotateX(12deg) scale(.94); }
    .js .project-card[data-reveal].revealed { transform: perspective(1200px) translate3d(0, 0, 0) rotateX(0) scale(1); }
    .js .timeline-card[data-reveal]:nth-child(odd) { transform: perspective(1100px) translate3d(-7vw, 22px, 30px) rotateY(8deg); }
    .js .timeline-card[data-reveal]:nth-child(even) { transform: perspective(1100px) translate3d(7vw, 22px, 30px) rotateY(-8deg); }
    .js .timeline-card[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateY(0); }
    .js .contact-section .contact-layout > [data-reveal]:first-child { transform: perspective(1200px) translate3d(-4vw, 35px, -90px) rotateY(5deg); }
    .js .contact-section .contact-layout > [data-reveal]:first-child.revealed { transform: perspective(1200px) translate3d(0, 0, 0) rotateY(0); }
    .js .contact-section .contact-list[data-reveal] { transform: perspective(1200px) translate3d(4vw, 45px, -130px) rotateY(-7deg); }
    .js .contact-section .contact-list[data-reveal].revealed { transform: perspective(1200px) translate3d(0, 0, 0) rotateY(0); }
    .js [data-reveal].revealed :is(h1, h2, h3, p) { animation: text-focus .7s var(--ease) both; }
    .js [data-reveal].revealed :is(h2, h3, p):nth-child(2) { animation-delay: 80ms; }
    .js [data-reveal].revealed :is(h3, p):nth-child(3) { animation-delay: 150ms; }
    @keyframes text-focus { from { opacity: .35; filter: blur(5px); transform: translateY(9px); } to { opacity: 1; filter: blur(0); transform: translateY(0); } }
    .js section[data-scene] > .section-inner { transition: transform 1s var(--ease); transform: perspective(1500px) rotateX(1.2deg) translateY(10px); transform-origin: 50% 0; }
    .js section[data-scene].scene-visible > .section-inner { transform: perspective(1500px) rotateX(0) translateY(0); }
    [data-tilt] { transform-style: preserve-3d; will-change: transform; }
    .project-card[data-tilt], .skill-card[data-tilt], .research-card[data-tilt], .leadership-card[data-tilt] {
      transform: perspective(1000px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg));
      transition: transform .35s var(--ease), border-color .3s ease, box-shadow .3s ease;
    }
    .project-card[data-tilt]:hover, .skill-card[data-tilt]:hover, .research-card[data-tilt]:hover, .leadership-card[data-tilt]:hover {
      transform: perspective(1000px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg)) translateY(-4px) translateZ(5px);
    }
    .button[data-magnetic] { transform: translate(var(--mag-x, 0px), var(--mag-y, 0px)); }
    .button[data-magnetic]:hover { transform: translate(var(--mag-x, 0px), calc(var(--mag-y, 0px) - 3px)) scale(1.02); }
    .cursor-glow, .cursor-dot { position: fixed; z-index: 80; pointer-events: none; opacity: 0; }
    .cursor-glow {
      top: 0;
      left: 0;
      width: 23rem;
      height: 23rem;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(115, 80, 255, .1), rgba(53, 206, 255, .045) 36%, transparent 70%);
      mix-blend-mode: screen;
      will-change: transform;
    }
    .cursor-dot { top: 0; left: 0; width: 7px; height: 7px; border-radius: 50%; background: #c4f6ff; box-shadow: 0 0 14px rgba(82, 223, 255, .9); }
    .cursor-dot::before { position: absolute; inset: -9px; border: 1px solid rgba(171, 152, 255, .65); border-radius: 50%; content: ""; transition: transform .25s ease, border-color .25s ease; }
    .cursor-dot.is-hovering::before { border-color: #7deaff; transform: scale(1.35); }
    .has-fine-pointer .cursor-glow, .has-fine-pointer .cursor-dot { opacity: 1; }
    .has-fine-pointer, .has-fine-pointer a, .has-fine-pointer button, .has-fine-pointer summary { cursor: none; }
    .photo-slot[data-tilt] { transform: perspective(1000px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg)); transition: transform .4s var(--ease); }
    .photo-slot[data-tilt]:hover { transform: perspective(1000px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg)) translateY(-3px); }
    .timeline { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    @media (max-width: 900px) {
      .about-panel { grid-template-columns: .8fr 1.2fr; }
      .about-photo-slot { grid-column: 1 / -1; min-height: 180px; }
      .leadership-layout { grid-template-columns: 1fr 1fr; }
      .research-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .timeline::before { left: 50%; }
    }
    @media (max-width: 640px) {
      .nav-links { border-color: rgba(182, 170, 237, .2); background: rgba(12, 14, 27, .98); box-shadow: 0 14px 40px rgba(0, 0, 0, .45); }
      .nav-links a { color: #d0ccdf; }
      .nav-links a:hover { background: rgba(140, 102, 237, .15); }
      .hero { background: radial-gradient(ellipse at 82% 25%, rgba(114, 63, 206, .2), transparent 23rem), linear-gradient(160deg, #080910, #0d1020 64%, #120d1e); }
      .hero::after { top: 18%; right: -20rem; width: 29rem; height: 29rem; }
      .about-panel { grid-template-columns: 1fr; }
      .about-photo-slot { grid-column: auto; min-height: 230px; }
      .research-grid, .course-grid, .leadership-layout { grid-template-columns: 1fr; }
      .leadership-photos { height: 320px; min-height: 320px; }
      .research-card { min-height: 185px; }
      .timeline { grid-template-columns: 1fr; }
      .timeline::before { left: 5px; }
      .timeline-card { margin-left: .5rem; }
      .js section[data-scene] > .section-inner { transform: perspective(1100px) rotateX(.6deg) translateY(7px); }
      .hero::after, .photo-slot::before, .ideas-lab::before { animation: none; }
    }
    @media (hover: none), (pointer: coarse), (prefers-reduced-motion: reduce) {
      .cursor-glow, .cursor-dot { display: none; }
      [data-tilt]:not([data-reveal]) { transform: none !important; will-change: auto; }
      .button[data-magnetic], .button[data-magnetic]:hover { transform: none; }
      .has-fine-pointer, .has-fine-pointer a, .has-fine-pointer button, .has-fine-pointer summary { cursor: auto; }
    }
    @media (prefers-reduced-motion: reduce) {
      .js [data-reveal] { opacity: 1; transform: none; filter: none; transition: none; }
      .js section[data-scene] > .section-inner { transform: none; transition: none; }
      .hero-title-word > span, .photo-slot::before, .ideas-lab::before, .hero::after, .portrait-label, .plan-chip, .portrait-glow, .contact-layout::before { animation: none; }
      .js .hero-visual[data-reveal], .js .hero-visual[data-reveal].revealed,
      .js .about-photo-slot[data-reveal], .js .about-photo-slot[data-reveal].revealed,
      .js .about-copy[data-reveal], .js .about-copy[data-reveal].revealed,
      .js .leadership-photo[data-reveal], .js .leadership-photo[data-reveal].revealed,
      .js .skill-card[data-reveal], .js .skill-card[data-reveal].revealed,
      .js .project-card[data-reveal], .js .project-card[data-reveal].revealed,
      .js .timeline-card[data-reveal], .js .timeline-card[data-reveal].revealed,
      .js .contact-section .contact-layout > [data-reveal]:first-child,
      .js .contact-section .contact-layout > [data-reveal]:first-child.revealed,
      .js .contact-section .contact-list[data-reveal], .js .contact-section .contact-list[data-reveal].revealed { transform: none; clip-path: none; }
      .hero-visual[data-reveal] .portrait-frame img, .photo-slot img { transform: none; clip-path: none; transition: none; }
      .js .hero-visual[data-reveal] .portrait-frame img,
      .js .hero-visual[data-reveal].revealed .portrait-frame img,
      .js .about-photo-slot[data-reveal] img,
      .js .about-photo-slot[data-reveal].revealed img,
      .js .leadership-photo[data-reveal] img,
      .js .leadership-photo--secondary[data-reveal] img,
      .js .leadership-photo[data-reveal].revealed img { transform: none; clip-path: none; transition: none; }
    }

    :root {
      --paper: #071513;
      --paper-deep: #0c211d;
      --ink: #edf5f0;
      --muted: #a7bbb2;
      --line: rgba(183, 218, 203, .16);
      --rose: #42c997;
      --rose-dark: #9de2c6;
      --coral: #e8c68b;
      --lilac: #64dfd1;
      --sage: #70ce9e;
      --card: rgba(13, 30, 26, .8);
    }
    body {
      background:
        radial-gradient(ellipse at 85% 8%, rgba(54, 166, 123, .1), transparent 30rem),
        radial-gradient(ellipse at 8% 45%, rgba(61, 194, 177, .06), transparent 34rem),
        var(--paper);
      color: var(--ink);
    }
    .site-header { border-color: rgba(165, 215, 191, .12); background: rgba(7, 21, 19, .74); }
    .wordmark-mark { border-color: rgba(100, 223, 209, .42); color: var(--lilac); box-shadow: inset 0 0 18px rgba(100, 223, 209, .08); }
    .wordmark-name { color: #edf5f0; }
    .nav-links a, .header-contact { color: #a8bbb3; }
    .nav-links a:hover, .nav-links a[aria-current="location"], .header-contact:hover { color: var(--coral); }
    .menu-toggle { border-color: var(--line); background: rgba(12, 33, 29, .92); color: var(--ink); }
    .hero {
      min-height: max(760px, 100svh);
      background:
        radial-gradient(ellipse at 76% 48%, rgba(38, 148, 105, .17), transparent 32rem),
        radial-gradient(ellipse at 19% 87%, rgba(42, 168, 155, .09), transparent 30rem),
        linear-gradient(132deg, #071513 15%, #0a1c19 62%, #10231e);
    }
    .hero::before {
      background-image: linear-gradient(rgba(120, 183, 157, .08) 1px, transparent 1px), linear-gradient(90deg, rgba(120, 183, 157, .08) 1px, transparent 1px);
      opacity: .2;
      mask-image: radial-gradient(ellipse at 68% 47%, black, transparent 69%);
    }
    .hero::after {
      border-color: rgba(100, 223, 209, .17);
      box-shadow: 0 0 90px rgba(52, 179, 132, .09), inset 0 0 70px rgba(100, 223, 209, .06);
    }
    .hero-watermark { color: rgba(222, 241, 230, .035); }
    .hero-meta, .scroll-cue { color: #91a99f; }
    .hero-meta strong { color: #e6efe8; }
    .eyebrow, .section-kicker { color: var(--lilac); }
    h1 { color: #edf5f0; }
    h1 em, .contact-heading em {
      background: linear-gradient(105deg, #83dfad 0%, #54d4bd 52%, #e8c68b 100%);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      filter: drop-shadow(0 0 24px rgba(82, 194, 146, .12));
    }
    h1 em > span { background: linear-gradient(105deg, #83dfad, #54d4bd 52%, #e8c68b); background-clip: text; -webkit-background-clip: text; color: transparent; }
    .hero-intro, .section-heading > p { color: #a7bbb2; }
    .focus-line { color: #a7bbb2; }
    .focus-line b { color: #edf5f0; }
    .focus-line::before { background: var(--sage); box-shadow: 0 0 16px rgba(112, 206, 158, .45); }
    .button {
      border-color: transparent;
      background: linear-gradient(110deg, #198b68, #38b99a 57%, #8ecf9e);
      box-shadow: 0 8px 26px rgba(34, 138, 104, .2);
      color: #f4fbf7;
    }
    .button:hover { border-color: rgba(100, 223, 209, .6); background: rgba(12, 32, 27, .94); color: #fff; box-shadow: 0 0 24px rgba(100, 223, 209, .12); }
    .button.secondary { border-color: rgba(183, 218, 203, .23); background: rgba(12, 31, 26, .58); color: #e6efe8; }
    .button.secondary:hover { border-color: var(--lilac); color: #fff; }
    .hero-content { grid-template-columns: minmax(0, 1.08fr) minmax(300px, .82fr); align-items: center; }
    .hero-copy { align-self: center; }
    .hero-visual {
      position: relative;
      display: grid;
      width: min(100%, 520px);
      height: min(62svh, 560px);
      align-self: center;
      justify-self: center;
      place-items: center;
      overflow: visible;
      perspective: 1100px;
    }
    .hero-core {
      position: relative;
      z-index: 1;
      display: grid;
      width: clamp(190px, 28vw, 350px);
      aspect-ratio: 1;
      place-items: center;
      border: 1px solid rgba(125, 222, 183, .44);
      border-radius: 50%;
      background:
        radial-gradient(circle at 34% 30%, rgba(157, 226, 198, .42), transparent 26%),
        radial-gradient(circle at 66% 70%, rgba(42, 167, 133, .4), transparent 38%),
        linear-gradient(145deg, rgba(16, 70, 53, .9), rgba(8, 28, 26, .96) 68%);
      box-shadow: 0 0 80px rgba(42, 174, 130, .16), inset 0 0 48px rgba(100, 223, 209, .08);
      animation: core-drift 8s ease-in-out infinite alternate;
      transform-style: preserve-3d;
    }
    .hero-core::before, .hero-core::after {
      position: absolute;
      inset: 10%;
      border: 1px solid rgba(100, 223, 209, .2);
      border-radius: 50%;
      content: "";
      transform: rotateX(65deg) rotateZ(-25deg);
    }
    .hero-core::after { inset: 19%; border-color: rgba(232, 198, 139, .2); transform: rotateY(65deg) rotateZ(35deg); }
    .hero-core span { color: #d7eee2; font-family: var(--serif); font-size: clamp(2rem, 5vw, 4.5rem); letter-spacing: .16em; text-shadow: 0 0 24px rgba(100, 223, 209, .28); }
    .hero-orbit { position: absolute; border: 1px solid rgba(100, 223, 209, .2); border-radius: 50%; pointer-events: none; }
    .hero-orbit--outer { inset: 11% 1%; transform: rotate(-24deg); }
    .hero-orbit--outer::before, .hero-orbit--inner::after { position: absolute; width: 9px; height: 9px; border-radius: 50%; background: var(--coral); box-shadow: 0 0 18px rgba(232, 198, 139, .48); content: ""; }
    .hero-orbit--outer::before { top: 17%; left: 14%; }
    .hero-orbit--inner { inset: 18% 9%; border-color: rgba(126, 220, 174, .16); transform: rotate(38deg); }
    .hero-orbit--inner::after { right: 12%; bottom: 18%; width: 6px; height: 6px; background: var(--lilac); }
    .hero-coordinate { position: absolute; color: #a9c5b7; font-size: .58rem; letter-spacing: .16em; }
    .hero-coordinate--one { top: 19%; left: 2%; }
    .hero-coordinate--two { right: 1%; bottom: 20%; color: var(--coral); }
    @keyframes core-drift { to { transform: translate3d(0, -10px, 20px) rotateY(6deg); } }
    .js .hero-visual[data-reveal] { transform: perspective(1100px) translate3d(4vw, 25px, -80px) rotateY(-12deg) scale(.9); }
    .js .hero-visual[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateY(0) scale(1); }

    .about-section { background: radial-gradient(ellipse at 8% 52%, rgba(40, 130, 94, .13), transparent 32rem), #091a17; }
    .about-panel { grid-template-columns: .62fr 1.38fr; padding: 0; border: 0; border-radius: 0; background: transparent; box-shadow: none; }
    .about-aside h2, .section-heading h2, .contact-heading { color: #eaf3ed; }
    .about-aside h2 em { color: var(--coral); }
    .about-mark { color: var(--lilac); }
    .about-copy p { color: #b2c2b9; }
    .focus-tags span { border-color: rgba(100, 223, 209, .2); background: rgba(22, 65, 50, .42); color: #cadbd1; }
    .skills-section { background: radial-gradient(ellipse at 82% 18%, rgba(45, 136, 99, .15), transparent 34rem), linear-gradient(130deg, #0d211d, #091815 56%, #10221c); }
    .skill-card, .education-card {
      border-color: rgba(147, 195, 168, .18);
      background: linear-gradient(145deg, rgba(20, 43, 34, .82), rgba(12, 29, 25, .75));
      box-shadow: 0 16px 42px rgba(0, 0, 0, .18), inset 0 1px rgba(255, 255, 255, .025);
      color: #eaf3ed;
    }
    .skill-card {
      min-height: 0;
      padding: 1.3rem 0 0;
      border: 0;
      border-top: 1px solid rgba(147, 195, 168, .24);
      border-radius: 0;
      background: transparent;
      box-shadow: none;
    }
    .skill-card:last-child { grid-column: auto; min-height: 0; }
    .skill-card:hover, .education-card:hover { border-color: rgba(100, 223, 209, .4); box-shadow: none; }
    .skill-index, .education-date { color: #87ddb1; }
    .skill-card h3, .education-card h3 { color: #edf5f0; }
    .skill-card p, .education-card p { color: #a9bbb2; }
    .skill-pills span, .project-tags span { border-color: rgba(139, 192, 163, .16); background: rgba(60, 110, 82, .18); color: #cadbd1; }
    .projects-section { background: radial-gradient(ellipse at 95% 44%, rgba(39, 144, 131, .08), transparent 34rem), #071512; }
    .project-card, .research-card { border-color: rgba(147, 195, 168, .16); background: transparent; box-shadow: none; }
    .project-card:hover, .research-card:hover { border-color: transparent; box-shadow: none; }
    .project-card { overflow: visible; border: 0; border-radius: 0; }
    .project-card.featured { align-items: center; gap: clamp(1.5rem, 4vw, 3.5rem); }
    .project-art { border-radius: 18px; }
    .project-art::before { background: radial-gradient(ellipse at 20% 75%, rgba(52, 178, 135, .16), transparent 43%), radial-gradient(ellipse at 80% 16%, rgba(83, 192, 177, .14), transparent 48%), linear-gradient(135deg, #0c211c, #12251e); }
    .project-art--banking { background: linear-gradient(145deg, #10241d, #132822); }
    .project-art--shop { background: linear-gradient(145deg, #14221b, #1d2920); }
    .project-art--planforge { background-color: #0b1c17; }
    .plan-canvas { border-color: rgba(100, 223, 209, .28); background-color: rgba(10, 28, 23, .91); }
    .plan-canvas svg text { fill: #a7bbb2 !important; }
    .plan-canvas svg [stroke="#455747"] { stroke: #d7e5dc; }
    .plan-canvas svg [stroke="#89a08b"] { stroke: #64dfd1; }
    .plan-canvas svg [stroke="#d9857e"] { stroke: #e8c68b; }
    .plan-canvas svg [stroke="#e9b5ad"] { stroke: #70ce9e; }
    .plan-canvas svg [stroke="#829581"] { stroke: #9de2c6; }
    .plan-canvas svg [stroke="#c33c68"] { stroke: #e8c68b; }
    .plan-canvas svg [fill="#9f294f"] { fill: #e8c68b; }
    .plan-note, .bank-window, .shop-window { border-color: rgba(166, 204, 179, .18); background: rgba(12, 28, 23, .92); color: #b4c6ba; }
    .plan-note b, .bank-balance strong, .shop-nav b, .project-copy h3 { color: #edf5f0; }
    .art-label { color: #a9c5b7; }
    .bank-top, .bank-activity { border-color: rgba(166, 204, 179, .15); color: #aebfb5; }
    .bank-top b, .project-index { color: #7fdcb2; }
    .bank-balance small, .bank-activity small, .shop-nav, .shop-product small { color: #a7bbb2; }
    .bank-actions span { background: rgba(56, 174, 130, .16); color: #9de2c6; }
    .status { border-color: rgba(183, 218, 203, .2); color: #bac9c1; }
    .status.ongoing { border-color: rgba(112, 206, 158, .34); background: rgba(112, 206, 158, .08); color: #9de2c6; }
    .project-description { color: #acbdb4; }
    .project-details { border-color: rgba(183, 218, 203, .14); }
    .project-details summary { color: var(--lilac); }
    .project-details ul { color: #b1c0b7; }
    .project-details li::before { color: var(--coral); }
    .project-copy { padding: 0; }
    .project-card.featured .project-copy { padding: 1rem 0; }
    .ideas-section { background: radial-gradient(ellipse at 78% 22%, rgba(44, 134, 97, .15), transparent 35rem), linear-gradient(135deg, #0c1e19, #0a1718 58%, #11201a); }
    .ideas-lab::before { border-color: rgba(100, 223, 209, .12); box-shadow: 0 0 70px rgba(60, 172, 127, .08), inset 0 0 50px rgba(100, 223, 209, .04); }
    .idea-card { padding: 1.15rem 0; border: 0; border-top: 1px solid rgba(147, 195, 168, .2); border-radius: 0; background: transparent; box-shadow: none; }
    .idea-card:hover { background: transparent; box-shadow: none; }
    .idea-label { color: #9de2c6; }
    .idea-card h3 { color: #edf5f0; }
    .idea-card p { color: #b2c2b9; }
    .research-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2.8rem 1.45rem; }
    .research-card { min-height: 0; padding: 0; overflow: visible; border: 0; border-radius: 0; }
    .research-card::after { display: none; }
    .research-art { position: relative; aspect-ratio: 6 / 5; margin: 0 0 1.1rem; overflow: hidden; border-radius: 14px; background: #081411; box-shadow: 0 18px 42px rgba(0, 0, 0, .22); }
    .research-art img { width: 100%; height: 100%; object-fit: cover; transition: clip-path 1s var(--ease), transform 1.1s var(--ease); }
    .research-card:hover .research-art img { transform: scale(1.035); }
    .js .research-card:nth-child(3n + 1) .research-art img { clip-path: inset(0 0 100% 0); transform: scale(1.08); }
    .js .research-card:nth-child(3n + 2) .research-art img { clip-path: inset(0 100% 0 0); transform: scale(1.08); }
    .js .research-card:nth-child(3n) .research-art img { clip-path: inset(100% 0 0 0); transform: scale(1.08); }
    .js .research-card.revealed .research-art img { clip-path: inset(0); transform: scale(1); }
    .research-card h3 { margin: .55rem 0 .45rem; color: #eaf3ed; }
    .research-card p { max-width: 38rem; color: #afbeb6; }
    .research-card--interest { align-self: center; padding: 1.5rem 0; border-top: 1px solid rgba(100, 223, 209, .2); border-bottom: 1px solid rgba(100, 223, 209, .2); }
    .research-card--interest .research-icon { display: none; }
    .research-status { color: #9de2c6; }
    .research-scope, .research-icon { color: #88ded4; }
    .research-icon { border-color: rgba(100, 223, 209, .26); background: rgba(42, 111, 95, .18); }
    .research-note { color: #aabbb2; }
    .experience-section { background: linear-gradient(120deg, #091b17, #0b1919 65%, #102019); }
    .timeline::before { background: linear-gradient(180deg, transparent, rgba(100, 223, 209, .38), rgba(112, 206, 158, .32), transparent); }
    .timeline-card { border-color: rgba(137, 190, 160, .17); background: linear-gradient(145deg, rgba(19, 42, 34, .82), rgba(11, 27, 24, .82)); box-shadow: 0 16px 40px rgba(0, 0, 0, .2), inset 0 1px rgba(255, 255, 255, .025); }
    .timeline-card::before { background: linear-gradient(var(--lilac), var(--sage)); box-shadow: 0 0 13px rgba(100, 223, 209, .32); }
    .timeline-date { color: #9de2c6; }
    .timeline-card h3 { color: #edf5f0; }
    .timeline-org, .timeline-card p { color: #b0c0b7; }
    .timeline-status { border-color: rgba(112, 206, 158, .28); background: rgba(112, 206, 158, .07); color: #a6e2bf; }
    .education-section { background: radial-gradient(ellipse at 84% 30%, rgba(51, 135, 105, .12), transparent 34rem), #0c1c18; }
    .courses-section { background: #081714; }
    .course-card { border-color: rgba(112, 206, 158, .2); background: linear-gradient(135deg, rgba(16, 48, 37, .7), rgba(11, 28, 25, .9)); box-shadow: inset 0 1px rgba(255, 255, 255, .03); }
    .course-card::after { border-color: rgba(100, 223, 209, .14); box-shadow: 0 0 35px rgba(100, 223, 209, .07); }
    .course-type { color: #9de2c6; }
    .course-card h3, .certification strong { color: #edf5f0; }
    .course-card p, .certification span { color: #b0c0b7; }
    .certifications-section { background: linear-gradient(132deg, #0c1c18, #081512 60%, #10201a); }
    .certification { border-color: rgba(232, 198, 139, .2); background: linear-gradient(125deg, rgba(36, 44, 30, .58), rgba(13, 28, 24, .84)); }
    .certification-mark { background: rgba(232, 198, 139, .12); color: var(--coral); }
    .leadership-section { background: radial-gradient(ellipse at 12% 72%, rgba(48, 141, 132, .11), transparent 34rem), linear-gradient(110deg, #081815, #0d1d1b 58%, #11201a); }
    .leadership-layout { grid-template-columns: 1fr; }
    .leadership-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.4rem; padding: 0; }
    .leadership-grid::before, .leadership-card::before { display: none; }
    .leadership-card { padding: 1.1rem 0; border: 0; border-top: 1px solid rgba(100, 223, 209, .2); border-radius: 0; background: transparent; }
    .leadership-card h3 { color: #edf5f0; }
    .leadership-card p { color: #b1c0b7; }
    .leadership-card .research-status { color: #9de2c6; }
    .leadership-card:hover { border-color: rgba(232, 198, 139, .4); box-shadow: none; }
    .contact-section {
      background:
        radial-gradient(ellipse at 15% 80%, rgba(51, 169, 131, .12), transparent 30rem),
        radial-gradient(ellipse at 85% 25%, rgba(71, 160, 142, .1), transparent 31rem),
        linear-gradient(125deg, #0c1c19, #081614 58%, #132019);
    }
    .contact-section::after { background: radial-gradient(circle, rgba(100, 223, 209, .16), rgba(112, 206, 158, .05) 34%, transparent 68%); }
    .contact-intro { color: #b3c1b9; }
    .contact-card { border-color: rgba(160, 204, 177, .18); background: linear-gradient(145deg, rgba(20, 42, 34, .8), rgba(12, 28, 25, .88)); box-shadow: inset 0 1px rgba(255, 255, 255, .025); }
    .contact-card:hover { border-color: rgba(100, 223, 209, .36); box-shadow: 0 14px 34px rgba(0, 0, 0, .2), 0 0 28px rgba(100, 223, 209, .07); }
    .contact-label { color: #9de2c6; }
    .contact-value { color: #edf5f0; }
    .contact-note { color: #a8bbb2; }
    .site-footer { border-color: rgba(183, 218, 203, .12); background: #06120f; color: #92a99e; }
    .site-footer a:hover { color: var(--coral); }
    .toast { border: 1px solid rgba(120, 187, 157, .2); background: #10251e; color: #edf5f0; box-shadow: 0 10px 35px rgba(0, 0, 0, .32); }
    .auth-nav-link, .nav-logout button { border: 0; background: transparent; color: #a8c0b3; cursor: pointer; font-size: .74rem; transition: color .2s ease; }
    .auth-nav-link:hover, .nav-logout button:hover { color: var(--coral); }
    .auth-nav-link--accent { color: var(--coral); }
    .nav-logout { display: flex; margin: 0; }
    .js .hero-visual[data-reveal] { transition: opacity .85s var(--ease), transform 1s var(--ease), filter .85s var(--ease); }
    .js .hero-visual[data-reveal].revealed { transform: perspective(1100px) translate3d(0, 0, 0) rotateY(0) scale(1); }
    .hero-visual { isolation: isolate; margin: 0; }
    .hero-visual::before {
      position: absolute;
      right: 4%;
      bottom: 1%;
      left: 4%;
      z-index: 0;
      height: 48%;
      border-radius: 50%;
      background: radial-gradient(ellipse, rgba(47, 171, 126, .25), rgba(54, 154, 131, .08) 45%, transparent 72%);
      filter: blur(28px);
      content: "";
      animation: portrait-glow-breathe 7s ease-in-out infinite alternate;
    }
    .hero-portrait {
      position: absolute;
      bottom: 0;
      left: 50%;
      z-index: 1;
      width: auto;
      height: 100%;
      max-width: none;
      object-fit: contain;
      object-position: bottom;
      filter: drop-shadow(0 26px 52px rgba(0, 0, 0, .34));
      transform: translateX(-50%);
      transform-origin: center bottom;
    }
    .js .hero-visual[data-reveal] .hero-portrait { clip-path: inset(0 0 100% 0); transition: clip-path 1.1s var(--ease); }
    .js .hero-visual[data-reveal].revealed .hero-portrait { clip-path: inset(0); }
    .hero-coordinate { z-index: 2; }
    .hero-coordinate--one { top: 24%; left: -1%; }
    .hero-coordinate--two { right: -1%; bottom: 24%; }
    .footer-brand { display: inline-flex; align-items: center; }
    .footer-brand .wordmark-mark { width: 34px; height: 34px; border-color: rgba(100, 223, 209, .42); color: var(--lilac); }
    .portfolio-notice { width: fit-content; max-width: min(700px, calc(100% - 2rem)); margin: 6rem auto -5rem; padding: .8rem 1rem; border: 1px solid rgba(100, 223, 209, .24); border-radius: 999px; background: rgba(11, 34, 27, .92); color: #c9ead7; font-size: .72rem; text-align: center; }
    .portfolio-notice--error { border-color: rgba(232, 153, 126, .3); color: #f2c3ad; }
    @keyframes portrait-glow-breathe { to { opacity: .58; transform: scale(1.08); } }

    @media (max-width: 900px) {
      .hero-visual { height: min(58svh, 520px); }
      .hero-content { grid-template-columns: minmax(0, 1.08fr) minmax(240px, .82fr); gap: 2rem; }
      .research-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .leadership-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .site-header { min-height: 68px; padding: .8rem 1.15rem; }
      .header-right { gap: .65rem; }
      .header-contact { display: none; }
      .menu-toggle { display: grid; place-items: center; }
      .nav-links {
        position: absolute;
        top: calc(100% - .2rem);
        right: 1rem;
        left: 1rem;
        display: none;
        align-items: stretch;
        gap: .2rem;
        max-height: min(78vh, 620px);
        overflow: auto;
        padding: .5rem;
        border: 1px solid rgba(148, 197, 170, .18);
        border-radius: 16px;
        background: rgba(8, 25, 21, .98);
        box-shadow: 0 14px 40px rgba(0, 0, 0, .4);
        backdrop-filter: blur(12px);
      }
      .nav-links[data-open="true"] { display: flex; flex-direction: column; }
      .nav-links a, .nav-logout button { padding: .76rem .8rem; border-radius: 10px; text-align: left; }
      .nav-links a:hover { background: rgba(100, 223, 209, .08); }
      .nav-logout { display: block; }
    }
    @media (max-width: 640px) {
      .hero { min-height: 0; }
      .hero-content { grid-template-columns: 1fr; gap: .5rem; }
      .hero-copy { order: 0; }
      .hero-visual { order: 1; width: min(86vw, 410px); height: clamp(340px, 65svh, 500px); margin: .6rem auto 0; }
      .hero-core { width: clamp(180px, 58vw, 260px); }
      .hero-coordinate--one { top: 13%; left: 0; }
      .hero-coordinate--two { right: 0; bottom: 12%; }
      .about-panel { grid-template-columns: 1fr; padding: 0; }
      .skill-card, .skill-card:last-child { min-height: 0; padding: 1.1rem 0 0; }
      .project-card.featured { grid-template-columns: 1fr; }
      .project-card.featured .project-copy { padding: 0; }
      .research-grid, .leadership-grid { grid-template-columns: 1fr; }
      .research-grid { gap: 2rem; }
      .research-art { aspect-ratio: 6 / 5; }
      .research-card--interest { padding: 1.1rem 0; }
      .leadership-grid { gap: .4rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      .js .hero-visual[data-reveal], .js .hero-visual[data-reveal].revealed { transform: none; }
      .hero-portrait { clip-path: none; }
      .hero-core { animation: none; }
      .research-card .research-art img { clip-path: none; transition: none; }
    }
  </style>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="progress-track" aria-hidden="true"><div class="progress-bar" id="progressBar"></div></div>
  <div class="cursor-glow" id="cursorGlow" aria-hidden="true"></div>
  <div class="cursor-dot" id="cursorDot" aria-hidden="true"></div>
  <header class="site-header">
    <a class="wordmark" href="#home" aria-label="Muhammad Saif Paracha, home">
      <span class="wordmark-mark" aria-hidden="true">MS</span>
      <span class="wordmark-name">Muhammad Saif Paracha</span>
    </a>
    <div class="header-right">
      <nav class="nav-links" id="siteNavigation" aria-label="Main navigation">
        <a href="<?= escape_html(app_path('index.php#home')) ?>">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#experience">Experience</a>
        <a href="#education">Education</a>
        <a href="#projects">Projects</a>
        <a href="#research">Research</a>
        <a href="#leadership">Leadership</a>
        <a href="#contact">Contact</a>
        <?php if ($currentUser['role'] === 'admin'): ?>
          <a class="auth-nav-link" href="<?= escape_html(app_path('admin/dashboard.php')) ?>">Dashboard</a>
        <?php endif; ?>
        <form class="nav-logout" method="post" action="<?= escape_html(app_path('auth/logout.php')) ?>">
          <input type="hidden" name="csrf_token" value="<?= escape_html(csrf_token()) ?>">
          <button type="submit">Sign out</button>
        </form>
      </nav>
      <a class="header-contact" href="mailto:maliksaif00462@gmail.com">Let’s talk <span aria-hidden="true">↗</span></a>
      <button class="menu-toggle" id="menuToggle" type="button" aria-expanded="false" aria-controls="siteNavigation" aria-label="Open navigation">☰</button>
    </div>
  </header>

  <main id="main">
    <?php if ($portfolioNotice !== null): ?>
      <p class="portfolio-notice portfolio-notice--<?= escape_html((string) $portfolioNotice['type']) ?>" role="status"><?= escape_html((string) $portfolioNotice['message']) ?></p>
    <?php endif; ?>
    <section class="hero" id="home" aria-labelledby="heroTitle">
      <div class="hero-watermark" aria-hidden="true"><span style="--i:0">S</span><span style="--i:1">A</span><span style="--i:2">I</span><span style="--i:3">F</span></div>
      <div class="hero-meta"><strong>Computer Science</strong><span>Software · Applied AI · Design</span></div>
      <div class="hero-meta right"><strong>Based in</strong><span>Punjab, Pakistan</span></div>
      <div class="hero-content">
        <div class="hero-copy" data-reveal>
          <p class="eyebrow">Developer &amp; creative practitioner</p>
          <h1 id="heroTitle"><span class="hero-title-word"><span style="--word-delay:120ms">Muhammad</span></span> <span class="hero-title-word"><span style="--word-delay:260ms">Saif</span></span> <em class="hero-title-word"><span style="--word-delay:400ms">Paracha.</span></em></h1>
          <p class="hero-intro">I’m a computer science undergraduate building practical web applications and exploring AI for real-world architectural planning—with a creative practice in digital design.</p>
          <div class="hero-actions">
            <a class="button" href="#projects" data-magnetic>Explore my work <span aria-hidden="true">↘</span></a>
            <a class="button secondary" href="#contact" data-magnetic>Get in touch</a>
          </div>
          <p class="focus-line"><b>Current focus</b> PlanForge AI · Pakistan-focused floor planning</p>
        </div>
        <figure class="hero-visual" data-reveal data-delay="2">
          <img
            class="hero-portrait"
            src="<?= escape_html(app_path('images/saif-hero-cutout.png')) ?>"
            alt="Muhammad Saif Paracha"
            width="314"
            height="604"
            fetchpriority="high"
            decoding="async"
          >
          <span class="hero-portrait-glow" aria-hidden="true"></span>
          <span class="hero-coordinate hero-coordinate--one" aria-hidden="true">SOFTWARE / 01</span>
          <span class="hero-coordinate hero-coordinate--two" aria-hidden="true">DESIGN / 02</span>
        </figure>
      </div>
      <span class="scroll-cue" aria-hidden="true">Scroll to explore ↓</span>
    </section>

    <section class="section about-section" id="about" data-scene>
      <div class="section-inner">
        <div class="about-panel" data-reveal>
          <div class="about-aside">
            <div>
              <p class="section-kicker">01 / A little about me</p>
              <h2>Software with a <em>human point of view.</em></h2>
            </div>
            <span class="about-mark" aria-hidden="true">↗</span>
          </div>
          <div class="about-copy" data-reveal data-delay="1">
            <p>I’m pursuing a BS in Computer Science at Pak-Austria Fachhochschule (PAF-IAST), where I’m building a foundation in software development and applying it to useful, locally grounded ideas.</p>
            <p>My experience spans responsive front-end work, Python and Flask backends, database management, and Java applications. Alongside software, I work in graphic design and digital marketing—bringing visual communication and practical business needs into the way I think about digital products.</p>
            <p>Right now, that intersection is taking shape in PlanForge AI: a final-year project focused on architectural planning for Pakistani residential plots.</p>
            <div class="focus-tags" aria-label="Professional focus areas">
              <span>Applied AI &amp; PropTech</span>
              <span>Web development</span>
              <span>Digital design</span>
              <span>Local business platforms</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section skills-section" id="skills" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">02 / Tools &amp; practice</p><h2>Technical range, creative roots.</h2></div>
          <p>A considered mix of technologies and hands-on practice drawn from my studies, projects, and professional work.</p>
        </div>
        <div class="skill-groups">
          <article class="skill-card" data-reveal data-delay="1" data-tilt>
            <span class="skill-index">01</span>
            <h3>Programming &amp; web</h3>
            <p>Building responsive interfaces and working across application layers.</p>
            <div class="skill-pills"><span>Python</span><span>Flask</span><span>Java</span><span>HTML5</span><span>CSS3</span><span>JavaScript</span></div>
          </article>
          <article class="skill-card" data-reveal data-delay="2" data-tilt>
            <span class="skill-index">02</span>
            <h3>Data &amp; digital tools</h3>
            <p>Working with relational data, practical business tools, and commerce platforms.</p>
            <div class="skill-pills"><span>MySQL</span><span>MySQL Workbench</span><span>MS Excel</span><span>Shopify</span></div>
          </article>
          <article class="skill-card" data-reveal data-delay="3" data-tilt>
            <span class="skill-index">03</span>
            <h3>Design &amp; digital presence</h3>
            <p>Visual craft for brands, local businesses, and digital communication.</p>
            <div class="skill-pills"><span>Graphic design</span><span>Photo editing</span><span>Video editing</span><span>Brand identity</span><span>Google Business Profile</span><span>Digital marketing</span></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section experience-section" id="experience" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">03 / Work experience</p><h2>Learning by doing.</h2></div>
          <p>Web development, creative client work, and on-ground university community service.</p>
        </div>
        <div class="timeline">
          <article class="timeline-card" data-reveal data-delay="1">
            <span class="timeline-date">August 2024</span>
            <h3>Web Developer</h3>
            <span class="timeline-org">Glaxit Software House</span>
            <p>Developed and maintained responsive web interfaces with HTML5, CSS3, and JavaScript. Collaborated with the team on layout quality, cross-browser compatibility, and user workflows.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="2">
            <span class="timeline-date">2022 — Present</span>
            <h3>Freelance Graphic Designer &amp; Digital Marketing Specialist</h3>
            <span class="timeline-org">Self-employed · Taxila &amp; Wah Cantt</span>
            <p>Created signage, real-estate advertisements, flyers, and social visuals; managed Google Business Profile and Maps listings for local enterprises, including Awais Auto Parts &amp; Real Estate; and built Shopify storefronts.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="3">
            <span class="timeline-date">2024</span>
            <h3>Team Lead &amp; Community Service Organizer</h3>
            <span class="timeline-org">PAF-IAST · Haripur</span>
            <p>Led student project teams, coordinated task milestones, and organized on-ground university community service initiatives.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="4">
            <h3>Web Development Intern</h3>
            <span class="timeline-org">Glaxit Software House</span>
            <p>Hands-on exposure to frontend development, website development workflows, and modern web technologies.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="1">
            <h3>Digital Marketing Intern</h3>
            <span class="timeline-org">Prosensia</span>
            <p>Exposure to digital marketing, online branding, marketing strategies, digital communication, and online business growth.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="2">
            <h3>Glaxit Ambassador</h3>
            <span class="timeline-org">Glaxit Software House</span>
            <p>University-level representation and community engagement, with a focus on communication, networking, technology awareness, and connecting students with opportunities.</p>
            <span class="timeline-status">Currently working</span>
          </article>
          <article class="timeline-card" data-reveal data-delay="3">
            <h3>Head of Community Services</h3>
            <span class="timeline-org">PAF-IAST · Haripur</span>
            <p>On-ground community service involving student coordination, teamwork, community participation, and practical organizational support.</p>
          </article>
          <article class="timeline-card" data-reveal data-delay="4">
            <h3>University Leadership &amp; Management</h3>
            <span class="timeline-org">PAF-IAST · Haripur</span>
            <p>Managing university-related activities, coordinating students, supporting team collaboration, and carrying organizational and leadership responsibilities.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section education-section" id="education" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">04 / Education</p><h2>Building the foundation.</h2></div>
          <p>My academic path in computer science, with earlier study at The Scholars Science College and Cantt Public School and College.</p>
        </div>
        <div class="education-grid">
          <article class="education-card" data-reveal data-delay="1" data-tilt>
            <span class="education-date">2023 — Present</span>
            <h3>BS in Computer Science</h3>
            <p>Pak-Austria Fachhochschule: Institute of Applied Sciences and Technology (PAF-IAST), Haripur</p>
          </article>
          <article class="education-card" data-reveal data-delay="2" data-tilt>
            <span class="education-date">2021 — 2023</span>
            <h3>FSc · Higher Secondary</h3>
            <p>The Scholars Science College, Wah Cantt · FBISE</p>
          </article>
          <article class="education-card" data-reveal data-delay="3" data-tilt>
            <span class="education-date">2019 — 2021</span>
            <h3>SSC · Secondary</h3>
            <p>Cantt Public School and College, Wahdat Colony, Wah Cantt · FBISE</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section courses-section" id="courses" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">05 / Professional courses</p><h2>Visual communication, by design.</h2></div>
          <p>A creative course alongside my formal academic studies.</p>
        </div>
        <article class="course-card" data-reveal data-delay="1">
          <span class="course-type">Creative practice</span>
          <h3>Graphic Designing</h3>
          <p>Web Computer World Center · Graphic design fundamentals, visual communication, and digital design.</p>
        </article>
      </div>
    </section>

    <section class="section projects-section" id="projects" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">06 / Featured projects</p><h2>Ideas made tangible.</h2></div>
          <p>Selected projects: PlanForge is in development; the banking and e-commerce builds are completed.</p>
        </div>
        <div class="project-grid">
          <article class="project-card featured" data-reveal data-tilt>
            <div class="project-art project-art--planforge" aria-label="Illustrated architectural floor plan">
              <span class="art-label">PlanForge AI / Design study</span>
              <div class="plan-canvas" aria-hidden="true">
                <svg viewBox="0 0 360 270" role="img" aria-label="Illustrative residential floor-plan diagram">
                  <rect x="34" y="24" width="292" height="220" fill="#faf8f3" stroke="#455747" stroke-width="8"/>
                  <path d="M34 134h116M150 24v220M150 125h176M236 125v119M236 183h90" fill="none" stroke="#455747" stroke-width="6"/>
                  <path d="M41 88h50M95 31v45M163 70h52M244 31v64M163 211h55M248 154h70" fill="none" stroke="#89a08b" stroke-width="4"/>
                  <path d="M150 134a25 25 0 0 1 25 25M150 159h25M236 183a22 22 0 0 1 22 22M258 205h-22" fill="none" stroke="#d9857e" stroke-width="3"/>
                  <path d="M94 26v43M238 26v62M156 73h56M157 214h52M242 157h70" stroke="#e9b5ad" stroke-width="3"/>
                  <circle cx="102" cy="177" r="20" fill="#dbe4d9" stroke="#829581" stroke-width="2"/>
                  <path d="M102 159v36M84 177h36" stroke="#829581" stroke-width="2"/>
                  <text x="54" y="116" fill="#657566" font-size="12" font-family="Arial">LIVING</text>
                  <text x="172" y="112" fill="#657566" font-size="12" font-family="Arial">BEDROOM</text>
                  <text x="170" y="199" fill="#657566" font-size="11" font-family="Arial">KITCHEN</text>
                  <text x="252" y="225" fill="#657566" font-size="10" font-family="Arial">BATH</text>
                  <path d="M283 47v35m-8-8 8 8 8-8" fill="none" stroke="#c33c68" stroke-width="3"/>
                  <text x="278" y="39" fill="#9f294f" font-size="11" font-family="Arial">N</text>
                </svg>
              </div>
              <div class="plan-note"><b>5 &amp; 10 Marla</b>Pakistan plot context</div>
            </div>
            <div class="project-copy">
              <div class="project-topline"><span class="project-index">Project 01</span><span class="status ongoing">In development · Final Year Project</span></div>
              <h3>PlanForge AI</h3>
              <p class="project-description">A localized architectural floor-plan generator and 3D visualizer for 5-Marla and 10-Marla Pakistani residential plots. Its project scope combines AI-assisted 2D plans with interactive WebGL visualization.</p>
              <div class="project-tags"><span>Applied AI</span><span>WebGL visualization</span><span>Pakistani building bylaws</span><span>PKR cost estimation</span></div>
              <details class="project-details">
                <summary>Explore the project scope</summary>
                <ul>
                  <li>Compliance with CDA, RDA, and LDA building bylaws.</li>
                  <li>Sun-path and thermal analysis for residential layouts.</li>
                  <li>Live PKR Bill of Quantities (BoQ) cost estimation.</li>
                  <li>Currently under development; capabilities describe the FYP scope, not a released product.</li>
                </ul>
              </details>
            </div>
          </article>

          <article class="project-card" data-reveal data-delay="1" data-tilt>
            <div class="project-art project-art--banking" aria-hidden="true">
              <span class="art-label">Java / MySQL</span>
              <div class="bank-window">
                <div class="bank-top"><b>ACCOUNT OVERVIEW</b><span>•••</span></div>
                <div class="bank-balance"><small>Available balance</small><strong>Account summary</strong></div>
                <div class="bank-actions"><span>Transfer funds</span><span>Transactions</span></div>
                <div class="bank-activity"><span>Recent activity</span><small>Logged transactions</small></div>
              </div>
            </div>
            <div class="project-copy">
              <div class="project-topline"><span class="project-index">Project 02</span><span class="status">Completed project</span></div>
              <h3>Online Banking System</h3>
              <p class="project-description">A Java and MySQL banking management application for core account workflows and traceable transactions.</p>
              <div class="project-tags"><span>Java</span><span>MySQL</span></div>
              <details class="project-details">
                <summary>Features</summary>
                <ul>
                  <li>Account creation and balance inquiries.</li>
                  <li>Fund transfers with transaction logging.</li>
                </ul>
              </details>
            </div>
          </article>

          <article class="project-card" data-reveal data-delay="2" data-tilt>
            <div class="project-art project-art--shop" aria-hidden="true">
              <span class="art-label">Responsive storefront</span>
              <div class="shop-window">
                <div class="shop-nav"><b>ATELIER / SHOP</b><span>COLLECTION&nbsp;&nbsp; BAG 0</span></div>
                <div class="shop-products">
                  <div class="shop-product"><div class="product-shape"></div><small>Everyday Objects</small></div>
                  <div class="shop-product"><div class="product-shape"></div><small>Plant Collection</small></div>
                  <div class="shop-product"><div class="product-shape"></div><small>Studio Essentials</small></div>
                </div>
              </div>
            </div>
            <div class="project-copy">
              <div class="project-topline"><span class="project-index">Project 03</span><span class="status">Completed project</span></div>
              <h3>Responsive E-Commerce Web Platform</h3>
              <p class="project-description">A mobile-first shopping interface with product discovery and cart management built with core web technologies.</p>
              <div class="project-tags"><span>HTML5</span><span>CSS3</span><span>JavaScript</span></div>
              <details class="project-details">
                <summary>Features</summary>
                <ul>
                  <li>Dynamic product filtering and cart management.</li>
                  <li>Responsive layouts designed for mobile screens.</li>
                </ul>
              </details>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="section ideas-section" id="research" data-scene>
      <div class="section-inner ideas-lab">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">07 / Research &amp; innovation</p><h2>Research &amp; Future Projects</h2></div>
          <p>Early-stage ideas across intelligent systems, automation, and computer vision.</p>
        </div>
        <div class="research-grid">
          <article class="research-card" data-reveal data-delay="1" data-tilt>
            <figure class="research-art"><img src="images/projects/blockchain-system.jpg" alt="Blockchain-Based System concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Project concept</span>
            <h3>Blockchain-Based System</h3>
            <p>A blockchain-focused system concept featured in the supplied project portfolio.</p>
          </article>
          <article class="research-card" data-reveal data-delay="2" data-tilt>
            <figure class="research-art"><img src="images/projects/hr-automation-system.jpg" alt="HR Automation System concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Project concept</span>
            <h3>HR Automation System</h3>
            <p>An automation concept for human-resources work and organizational processes.</p>
          </article>
          <article class="research-card" data-reveal data-delay="3" data-tilt>
            <figure class="research-art"><img src="images/projects/behavior-detection-system.jpg" alt="Behavior Detection System concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Research concept</span>
            <h3>Behavior Detection System</h3>
            <p>A computer-vision research direction exploring how predefined visual patterns might be identified for further human review.</p>
          </article>
          <article class="research-card" data-reveal data-delay="1" data-tilt>
            <figure class="research-art"><img src="images/projects/ai-alert-detection-system.jpg" alt="AI Alert Detection System concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Research concept</span>
            <h3>AI Alert Detection System</h3>
            <p>An exploratory monitoring concept for analyzing visual events and surfacing predefined conditions for review.</p>
          </article>
          <article class="research-card" data-reveal data-delay="2" data-tilt>
            <figure class="research-art"><img src="images/projects/ai-based-cheating-detection.jpg" alt="AI-Based Cheating Detection concept visual for exam monitoring from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Assistive research concept</span>
            <h3>AI-Based Cheating Detection</h3>
            <p>A computer-vision concept for flagging predefined examination behaviors for human review, not for proving cheating or misconduct.</p>
          </article>
          <article class="research-card research-card--interest" data-reveal data-delay="3" data-tilt>
            <span class="research-icon" aria-hidden="true">◌</span>
            <span class="research-status">Research interest</span>
            <h3>Computer Vision Research</h3>
            <p>An area of exploration around visual understanding, event analysis, and assistive review workflows.</p>
            <span class="research-scope">Related directions: behavior analysis and event detection</span>
          </article>
          <article class="research-card" data-reveal data-delay="1" data-tilt>
            <figure class="research-art"><img src="images/projects/ai-video-intelligence-system.jpg" alt="AI Video Intelligence System concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Project concept</span>
            <h3>AI Video Intelligence System</h3>
            <p>An AI-focused video intelligence concept featured in the supplied project portfolio.</p>
          </article>
          <article class="research-card" data-reveal data-delay="2" data-tilt>
            <figure class="research-art"><img src="images/projects/ai-personal-assistant.jpg" alt="AI Personal Assistant concept visual from the supplied project portfolio" width="1200" height="1000" loading="lazy" decoding="async"></figure>
            <span class="research-status">Project concept</span>
            <h3>AI Personal Assistant</h3>
            <p>An AI personal-assistant concept featured in the supplied project portfolio.</p>
          </article>
        </div>
        <p class="research-note" data-reveal>These are exploratory concepts, not completed project claims.</p>
        <div class="idea-grid">
          <article class="idea-card" data-reveal data-delay="1">
            <span class="idea-label">Future concept</span>
            <div><h3>Residential Site Feasibility Explorer</h3><p>Extend the PropTech direction with a clear, map-based view of plot constraints, sunlight, and estimated construction inputs.</p></div>
          </article>
          <article class="idea-card" data-reveal data-delay="2">
            <span class="idea-label">Future concept</span>
            <div><h3>Local Business Presence Audit</h3><p>Explore a practical checklist that helps small businesses review the accuracy and completeness of their online listings and storefront information.</p></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section leadership-section" id="leadership" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">08 / Leadership &amp; community</p><h2>Leadership &amp; Community Impact</h2></div>
          <p>University representation, community service, and coordination responsibilities grounded in communication and teamwork.</p>
        </div>
        <div class="leadership-layout">
          <div class="leadership-grid">
            <article class="leadership-card" data-reveal data-delay="1" data-tilt>
              <span class="research-status">Glaxit Software House</span>
              <h3>Glaxit Ambassador</h3>
              <p>University-level representation, community engagement, communication and networking, technology awareness, and connecting students with opportunities.</p>
            </article>
            <article class="leadership-card" data-reveal data-delay="2" data-tilt>
              <span class="research-status">PAF-IAST · Haripur</span>
              <h3>Head of Community Services</h3>
              <p>Community service activities, student coordination, teamwork, community engagement, and organizational responsibilities.</p>
            </article>
            <article class="leadership-card" data-reveal data-delay="3" data-tilt>
              <span class="research-status">PAF-IAST · Haripur</span>
              <h3>University Leadership &amp; Management</h3>
              <p>Managing university-related activities, coordinating students, supporting team collaboration, and carrying organizational and leadership responsibilities.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="section certifications-section" id="certifications" data-scene>
      <div class="section-inner">
        <div class="section-heading" data-reveal>
          <div><p class="section-kicker">09 / Certification</p><h2>Creative practice, formally recognized.</h2></div>
          <p>One certification listed in my existing portfolio.</p>
        </div>
        <div class="certification" data-reveal data-delay="1">
          <span class="certification-mark" aria-hidden="true">✳</span>
          <div><strong>Certification in Graphic Designing</strong><span>POF Welfare Computer Center, Wah Cantt · 2022</span></div>
        </div>
      </div>
    </section>

    <section class="section contact-section" id="contact" data-scene>
      <div class="section-inner contact-layout">
        <div data-reveal>
          <p class="section-kicker">10 / Contact</p>
          <h2 class="contact-heading">Let’s build something <em>useful.</em></h2>
          <p class="contact-intro">Interested in software, applied AI, digital design, or a collaboration? Reach out directly.</p>
        </div>
        <div class="contact-list" data-reveal data-delay="2">
          <a class="contact-card" href="mailto:maliksaif00462@gmail.com">
            <span class="contact-label">Email</span>
            <span class="contact-value">maliksaif00462@gmail.com</span>
            <span class="contact-note">Open email ↗</span>
          </a>
          <a class="contact-card" href="tel:+923165742652">
            <span class="contact-label">Phone</span>
            <span class="contact-value">+92 316 5742652</span>
            <span class="contact-note">Call or save contact ↗</span>
          </a>
          <div class="contact-card">
            <span class="contact-label">Location</span>
            <span class="contact-value">Punjab, Pakistan</span>
            <span class="contact-note">Taxila &amp; Wah Cantt</span>
          </div>
          <div class="contact-card">
            <span class="contact-label">Languages</span>
            <span class="contact-value">English · Urdu</span>
            <span class="contact-note">Professional communication</span>
          </div>
        </div>
      </div>
    </section>
  </main>
  <footer class="site-footer">
    <a class="footer-brand" href="#home" aria-label="Muhammad Saif, back to top"><span class="wordmark-mark" aria-hidden="true">MS</span></a>
    <span>© <span id="year"></span> Muhammad Saif Paracha</span>
    <span>Software · AI · Design</span>
    <a href="#home">Back to top ↑</a>
  </footer>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script>
    document.documentElement.classList.add("js");

    const hasFinePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (hasFinePointer) document.documentElement.classList.add("has-fine-pointer");

    if (hasFinePointer && !prefersReducedMotion) {
      const cursorGlow = document.getElementById("cursorGlow");
      const cursorDot = document.getElementById("cursorDot");
      let pointerX = 0;
      let pointerY = 0;
      let pointerQueued = false;
      window.addEventListener("pointermove", event => {
        pointerX = event.clientX;
        pointerY = event.clientY;
        if (pointerQueued) return;
        pointerQueued = true;
        window.requestAnimationFrame(() => {
          cursorGlow.style.transform = `translate3d(${pointerX - 184}px, ${pointerY - 184}px, 0)`;
          cursorDot.style.transform = `translate3d(${pointerX - 3.5}px, ${pointerY - 3.5}px, 0)`;
          pointerQueued = false;
        });
      }, { passive: true });

      document.querySelectorAll("a, button, summary, [data-tilt]").forEach(element => {
        element.addEventListener("pointerenter", () => cursorDot.classList.add("is-hovering"));
        element.addEventListener("pointerleave", () => cursorDot.classList.remove("is-hovering"));
      });

      document.querySelectorAll("[data-tilt]").forEach(element => {
        element.addEventListener("pointermove", event => {
          const bounds = element.getBoundingClientRect();
          const x = (event.clientX - bounds.left) / bounds.width - .5;
          const y = (event.clientY - bounds.top) / bounds.height - .5;
          element.style.setProperty("--tilt-x", `${(y * -6).toFixed(2)}deg`);
          element.style.setProperty("--tilt-y", `${(x * 6).toFixed(2)}deg`);
        });
        element.addEventListener("pointerleave", () => {
          element.style.setProperty("--tilt-x", "0deg");
          element.style.setProperty("--tilt-y", "0deg");
        });
      });

      document.querySelectorAll("[data-magnetic]").forEach(element => {
        element.addEventListener("pointermove", event => {
          const bounds = element.getBoundingClientRect();
          const x = (event.clientX - bounds.left - bounds.width / 2) * .12;
          const y = (event.clientY - bounds.top - bounds.height / 2) * .12;
          element.style.setProperty("--mag-x", `${Math.max(-7, Math.min(7, x)).toFixed(2)}px`);
          element.style.setProperty("--mag-y", `${Math.max(-7, Math.min(7, y)).toFixed(2)}px`);
        });
        element.addEventListener("pointerleave", () => {
          element.style.setProperty("--mag-x", "0px");
          element.style.setProperty("--mag-y", "0px");
        });
      });
    }

    const progressBar = document.getElementById("progressBar");
    let scrollQueued = false;
    function updateScrollEffects() {
      const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
      progressBar.style.transform = `scaleX(${maxScroll > 0 ? window.scrollY / maxScroll : 0})`;
      scrollQueued = false;
    }
    window.addEventListener("scroll", () => {
      if (!scrollQueued) {
        window.requestAnimationFrame(updateScrollEffects);
        scrollQueued = true;
      }
    }, { passive: true });

    const revealElements = document.querySelectorAll("[data-reveal]");
    if ("IntersectionObserver" in window) {
      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("revealed");
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: .12, rootMargin: "0px 0px -30px 0px" });
      revealElements.forEach(element => revealObserver.observe(element));
    } else {
      revealElements.forEach(element => element.classList.add("revealed"));
    }

    const sceneElements = document.querySelectorAll("section[data-scene]");
    if ("IntersectionObserver" in window) {
      const sceneObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("scene-visible");
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: .08 });
      sceneElements.forEach(section => sceneObserver.observe(section));
    } else {
      sceneElements.forEach(section => section.classList.add("scene-visible"));
    }

    const menuToggle = document.getElementById("menuToggle");
    const navigation = document.getElementById("siteNavigation");
    function closeNavigation() {
      menuToggle.setAttribute("aria-expanded", "false");
      menuToggle.setAttribute("aria-label", "Open navigation");
      navigation.dataset.open = "false";
    }
    menuToggle.addEventListener("click", () => {
      const isOpen = menuToggle.getAttribute("aria-expanded") === "true";
      menuToggle.setAttribute("aria-expanded", String(!isOpen));
      menuToggle.setAttribute("aria-label", isOpen ? "Open navigation" : "Close navigation");
      navigation.dataset.open = String(!isOpen);
    });
    navigation.querySelectorAll("a").forEach(link => link.addEventListener("click", closeNavigation));
    document.addEventListener("keydown", event => {
      if (event.key === "Escape") closeNavigation();
    });

    if ("IntersectionObserver" in window) {
      const sections = document.querySelectorAll("main section[id]");
      const sectionObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          const link = navigation.querySelector(`a[href="#${entry.target.id}"]`);
          if (link && entry.isIntersecting) link.setAttribute("aria-current", "location");
          else if (link) link.removeAttribute("aria-current");
        });
      }, { rootMargin: "-30% 0px -60% 0px" });
      sections.forEach(section => sectionObserver.observe(section));
    }

    const toast = document.getElementById("toast");
    let toastTimer;
    document.querySelectorAll(".contact-card[href^='mailto:'], .contact-card[href^='tel:']").forEach(link => {
      link.addEventListener("click", () => {
        toast.textContent = link.href.startsWith("mailto:") ? "Opening your email app…" : "Opening your phone app…";
        toast.classList.add("show");
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove("show"), 1800);
      });
    });

    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
</body>
</html>
