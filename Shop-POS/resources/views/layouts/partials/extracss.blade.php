<style>
    /* Universal scrollbar hiding */

    /* Hide scrollbar for Chrome, Safari and Opera */
    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
      display: none; /* Safari and Chrome */
    }

    /* Hide scrollbar for IE, Edge */
    html,
    body {
      -ms-overflow-style: none; /* IE and Edge */
      scrollbar-width: none; /* Firefox */
    }
  </style>

  

  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <style>
    body {
      transition: opacity ease-in 0.2s;
    }
    body[unresolved] {
      opacity: 0;
      display: block;
      overflow: hidden;
      position: relative;
    }
  </style>
  <style type="text/css">
    .swal-icon--error {
      border-color: #f27474;
      -webkit-animation: animateErrorIcon 0.5s;
      animation: animateErrorIcon 0.5s;
    }
    .swal-icon--error__x-mark {
      position: relative;
      display: block;
      -webkit-animation: animateXMark 0.5s;
      animation: animateXMark 0.5s;
    }
    .swal-icon--error__line {
      position: absolute;
      height: 5px;
      width: 47px;
      background-color: #f27474;
      display: block;
      top: 37px;
      border-radius: 2px;
    }
    .swal-icon--error__line--left {
      -webkit-transform: rotate(45deg);
      transform: rotate(45deg);
      left: 17px;
    }
    .swal-icon--error__line--right {
      -webkit-transform: rotate(-45deg);
      transform: rotate(-45deg);
      right: 16px;
    }
    @-webkit-keyframes animateErrorIcon {
      0% {
        -webkit-transform: rotateX(100deg);
        transform: rotateX(100deg);
        opacity: 0;
      }
      to {
        -webkit-transform: rotateX(0deg);
        transform: rotateX(0deg);
        opacity: 1;
      }
    }
    @keyframes animateErrorIcon {
      0% {
        -webkit-transform: rotateX(100deg);
        transform: rotateX(100deg);
        opacity: 0;
      }
      to {
        -webkit-transform: rotateX(0deg);
        transform: rotateX(0deg);
        opacity: 1;
      }
    }
    @-webkit-keyframes animateXMark {
      0% {
        -webkit-transform: scale(0.4);
        transform: scale(0.4);
        margin-top: 26px;
        opacity: 0;
      }
      50% {
        -webkit-transform: scale(0.4);
        transform: scale(0.4);
        margin-top: 26px;
        opacity: 0;
      }
      80% {
        -webkit-transform: scale(1.15);
        transform: scale(1.15);
        margin-top: -6px;
      }
      to {
        -webkit-transform: scale(1);
        transform: scale(1);
        margin-top: 0;
        opacity: 1;
      }
    }
    @keyframes animateXMark {
      0% {
        -webkit-transform: scale(0.4);
        transform: scale(0.4);
        margin-top: 26px;
        opacity: 0;
      }
      50% {
        -webkit-transform: scale(0.4);
        transform: scale(0.4);
        margin-top: 26px;
        opacity: 0;
      }
      80% {
        -webkit-transform: scale(1.15);
        transform: scale(1.15);
        margin-top: -6px;
      }
      to {
        -webkit-transform: scale(1);
        transform: scale(1);
        margin-top: 0;
        opacity: 1;
      }
    }
    .swal-icon--warning {
      border-color: #f8bb86;
      -webkit-animation: pulseWarning 0.75s infinite alternate;
      animation: pulseWarning 0.75s infinite alternate;
    }
    .swal-icon--warning__body {
      width: 5px;
      height: 47px;
      top: 10px;
      border-radius: 2px;
      margin-left: -2px;
    }
    .swal-icon--warning__body,
    .swal-icon--warning__dot {
      position: absolute;
      left: 50%;
      background-color: #f8bb86;
    }
    .swal-icon--warning__dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      margin-left: -4px;
      bottom: -11px;
    }
    @-webkit-keyframes pulseWarning {
      0% {
        border-color: #f8d486;
      }
      to {
        border-color: #f8bb86;
      }
    }
    @keyframes pulseWarning {
      0% {
        border-color: #f8d486;
      }
      to {
        border-color: #f8bb86;
      }
    }
    .swal-icon--success {
      border-color: #a5dc86;
    }
    .swal-icon--success:after,
    .swal-icon--success:before {
      content: "";
      border-radius: 50%;
      position: absolute;
      width: 60px;
      height: 120px;
      background: #fff;
      -webkit-transform: rotate(45deg);
      transform: rotate(45deg);
    }
    .swal-icon--success:before {
      border-radius: 120px 0 0 120px;
      top: -7px;
      left: -33px;
      -webkit-transform: rotate(-45deg);
      transform: rotate(-45deg);
      -webkit-transform-origin: 60px 60px;
      transform-origin: 60px 60px;
    }
    .swal-icon--success:after {
      border-radius: 0 120px 120px 0;
      top: -11px;
      left: 30px;
      -webkit-transform: rotate(-45deg);
      transform: rotate(-45deg);
      -webkit-transform-origin: 0 60px;
      transform-origin: 0 60px;
      -webkit-animation: rotatePlaceholder 4.25s ease-in;
      animation: rotatePlaceholder 4.25s ease-in;
    }
    .swal-icon--success__ring {
      width: 80px;
      height: 80px;
      border: 4px solid hsla(98, 55%, 69%, 0.2);
      border-radius: 50%;
      box-sizing: content-box;
      position: absolute;
      left: -4px;
      top: -4px;
      z-index: 2;
    }
    .swal-icon--success__hide-corners {
      width: 5px;
      height: 90px;
      background-color: #fff;
      padding: 1px;
      position: absolute;
      left: 28px;
      top: 8px;
      z-index: 1;
      -webkit-transform: rotate(-45deg);
      transform: rotate(-45deg);
    }
    .swal-icon--success__line {
      height: 5px;
      background-color: #a5dc86;
      display: block;
      border-radius: 2px;
      position: absolute;
      z-index: 2;
    }
    .swal-icon--success__line--tip {
      width: 25px;
      left: 14px;
      top: 46px;
      -webkit-transform: rotate(45deg);
      transform: rotate(45deg);
      -webkit-animation: animateSuccessTip 0.75s;
      animation: animateSuccessTip 0.75s;
    }
    .swal-icon--success__line--long {
      width: 47px;
      right: 8px;
      top: 38px;
      -webkit-transform: rotate(-45deg);
      transform: rotate(-45deg);
      -webkit-animation: animateSuccessLong 0.75s;
      animation: animateSuccessLong 0.75s;
    }
    @-webkit-keyframes rotatePlaceholder {
      0% {
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
      }
      5% {
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
      }
      12% {
        -webkit-transform: rotate(-405deg);
        transform: rotate(-405deg);
      }
      to {
        -webkit-transform: rotate(-405deg);
        transform: rotate(-405deg);
      }
    }
    @keyframes rotatePlaceholder {
      0% {
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
      }
      5% {
        -webkit-transform: rotate(-45deg);
        transform: rotate(-45deg);
      }
      12% {
        -webkit-transform: rotate(-405deg);
        transform: rotate(-405deg);
      }
      to {
        -webkit-transform: rotate(-405deg);
        transform: rotate(-405deg);
      }
    }
    @-webkit-keyframes animateSuccessTip {
      0% {
        width: 0;
        left: 1px;
        top: 19px;
      }
      54% {
        width: 0;
        left: 1px;
        top: 19px;
      }
      70% {
        width: 50px;
        left: -8px;
        top: 37px;
      }
      84% {
        width: 17px;
        left: 21px;
        top: 48px;
      }
      to {
        width: 25px;
        left: 14px;
        top: 45px;
      }
    }
    @keyframes animateSuccessTip {
      0% {
        width: 0;
        left: 1px;
        top: 19px;
      }
      54% {
        width: 0;
        left: 1px;
        top: 19px;
      }
      70% {
        width: 50px;
        left: -8px;
        top: 37px;
      }
      84% {
        width: 17px;
        left: 21px;
        top: 48px;
      }
      to {
        width: 25px;
        left: 14px;
        top: 45px;
      }
    }
    @-webkit-keyframes animateSuccessLong {
      0% {
        width: 0;
        right: 46px;
        top: 54px;
      }
      65% {
        width: 0;
        right: 46px;
        top: 54px;
      }
      84% {
        width: 55px;
        right: 0;
        top: 35px;
      }
      to {
        width: 47px;
        right: 8px;
        top: 38px;
      }
    }
    @keyframes animateSuccessLong {
      0% {
        width: 0;
        right: 46px;
        top: 54px;
      }
      65% {
        width: 0;
        right: 46px;
        top: 54px;
      }
      84% {
        width: 55px;
        right: 0;
        top: 35px;
      }
      to {
        width: 47px;
        right: 8px;
        top: 38px;
      }
    }
    .swal-icon--info {
      border-color: #c9dae1;
    }
    .swal-icon--info:before {
      width: 5px;
      height: 29px;
      bottom: 17px;
      border-radius: 2px;
      margin-left: -2px;
    }
    .swal-icon--info:after,
    .swal-icon--info:before {
      content: "";
      position: absolute;
      left: 50%;
      background-color: #c9dae1;
    }
    .swal-icon--info:after {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      margin-left: -3px;
      top: 19px;
    }
    .swal-icon {
      width: 80px;
      height: 80px;
      border-width: 4px;
      border-style: solid;
      border-radius: 50%;
      padding: 0;
      position: relative;
      box-sizing: content-box;
      margin: 20px auto;
    }
    .swal-icon:first-child {
      margin-top: 32px;
    }
    .swal-icon--custom {
      width: auto;
      height: auto;
      max-width: 100%;
      border: none;
      border-radius: 0;
    }
    .swal-icon img {
      max-width: 100%;
      max-height: 100%;
    }
    .swal-title {
      color: rgba(0, 0, 0, 0.65);
      font-weight: 600;
      text-transform: none;
      position: relative;
      display: block;
      padding: 13px 16px;
      font-size: 27px;
      line-height: normal;
      text-align: center;
      margin-bottom: 0;
    }
    .swal-title:first-child {
      margin-top: 26px;
    }
    .swal-title:not(:first-child) {
      padding-bottom: 0;
    }
    .swal-title:not(:last-child) {
      margin-bottom: 13px;
    }
    .swal-text {
      font-size: 16px;
      position: relative;
      float: none;
      line-height: normal;
      vertical-align: top;
      text-align: left;
      display: inline-block;
      margin: 0;
      padding: 0 10px;
      font-weight: 400;
      color: rgba(0, 0, 0, 0.64);
      max-width: calc(100% - 20px);
      overflow-wrap: break-word;
      box-sizing: border-box;
    }
    .swal-text:first-child {
      margin-top: 45px;
    }
    .swal-text:last-child {
      margin-bottom: 45px;
    }
    .swal-footer {
      text-align: right;
      padding-top: 13px;
      margin-top: 13px;
      padding: 13px 16px;
      border-radius: inherit;
      border-top-left-radius: 0;
      border-top-right-radius: 0;
    }
    .swal-button-container {
      margin: 5px;
      display: inline-block;
      position: relative;
    }
    .swal-button {
      background-color: #7cd1f9;
      color: #fff;
      border: none;
      box-shadow: none;
      border-radius: 5px;
      font-weight: 600;
      font-size: 14px;
      padding: 10px 24px;
      margin: 0;
      cursor: pointer;
    }
    .swal-button[not:disabled]:hover {
      background-color: #78cbf2;
    }
    .swal-button:active {
      background-color: #70bce0;
    }
    .swal-button:focus {
      outline: none;
      box-shadow: 0 0 0 1px #fff, 0 0 0 3px rgba(43, 114, 165, 0.29);
    }
    .swal-button[disabled] {
      opacity: 0.5;
      cursor: default;
    }
    .swal-button::-moz-focus-inner {
      border: 0;
    }
    .swal-button--cancel {
      color: #555;
      background-color: #efefef;
    }
    .swal-button--cancel[not:disabled]:hover {
      background-color: #e8e8e8;
    }
    .swal-button--cancel:active {
      background-color: #d7d7d7;
    }
    .swal-button--cancel:focus {
      box-shadow: 0 0 0 1px #fff, 0 0 0 3px rgba(116, 136, 150, 0.29);
    }
    .swal-button--danger {
      background-color: #e64942;
    }
    .swal-button--danger[not:disabled]:hover {
      background-color: #df4740;
    }
    .swal-button--danger:active {
      background-color: #cf423b;
    }
    .swal-button--danger:focus {
      box-shadow: 0 0 0 1px #fff, 0 0 0 3px rgba(165, 43, 43, 0.29);
    }
    .swal-content {
      padding: 0 20px;
      margin-top: 20px;
      font-size: medium;
    }
    .swal-content:last-child {
      margin-bottom: 20px;
    }
    .swal-content__input,
    .swal-content__textarea {
      -webkit-appearance: none;
      background-color: #fff;
      border: none;
      font-size: 14px;
      display: block;
      box-sizing: border-box;
      width: 100%;
      border: 1px solid rgba(0, 0, 0, 0.14);
      padding: 10px 13px;
      border-radius: 2px;
      transition: border-color 0.2s;
    }
    .swal-content__input:focus,
    .swal-content__textarea:focus {
      outline: none;
      border-color: #6db8ff;
    }
    .swal-content__textarea {
      resize: vertical;
    }
    .swal-button--loading {
      color: transparent;
    }
    .swal-button--loading ~ .swal-button__loader {
      opacity: 1;
    }
    .swal-button__loader {
      position: absolute;
      height: auto;
      width: 43px;
      z-index: 2;
      left: 50%;
      top: 50%;
      -webkit-transform: translateX(-50%) translateY(-50%);
      transform: translateX(-50%) translateY(-50%);
      text-align: center;
      pointer-events: none;
      opacity: 0;
    }
    .swal-button__loader div {
      display: inline-block;
      float: none;
      vertical-align: baseline;
      width: 9px;
      height: 9px;
      padding: 0;
      border: none;
      margin: 2px;
      opacity: 0.4;
      border-radius: 7px;
      background-color: hsla(0, 0%, 100%, 0.9);
      transition: background 0.2s;
      -webkit-animation: swal-loading-anim 1s infinite;
      animation: swal-loading-anim 1s infinite;
    }
    .swal-button__loader div:nth-child(3n + 2) {
      -webkit-animation-delay: 0.15s;
      animation-delay: 0.15s;
    }
    .swal-button__loader div:nth-child(3n + 3) {
      -webkit-animation-delay: 0.3s;
      animation-delay: 0.3s;
    }
    @-webkit-keyframes swal-loading-anim {
      0% {
        opacity: 0.4;
      }
      20% {
        opacity: 0.4;
      }
      50% {
        opacity: 1;
      }
      to {
        opacity: 0.4;
      }
    }
    @keyframes swal-loading-anim {
      0% {
        opacity: 0.4;
      }
      20% {
        opacity: 0.4;
      }
      50% {
        opacity: 1;
      }
      to {
        opacity: 0.4;
      }
    }
    .swal-overlay {
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 0;
      overflow-y: auto;
      background-color: rgba(0, 0, 0, 0.4);
      z-index: 10000;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.3s;
    }
    .swal-overlay:before {
      content: " ";
      display: inline-block;
      vertical-align: middle;
      height: 100%;
    }
    .swal-overlay--show-modal {
      opacity: 1;
      pointer-events: auto;
    }
    .swal-overlay--show-modal .swal-modal {
      opacity: 1;
      pointer-events: auto;
      box-sizing: border-box;
      -webkit-animation: showSweetAlert 0.3s;
      animation: showSweetAlert 0.3s;
      will-change: transform;
    }
    .swal-modal {
      width: 478px;
      opacity: 0;
      pointer-events: none;
      background-color: #fff;
      text-align: center;
      border-radius: 5px;
      position: static;
      margin: 20px auto;
      display: inline-block;
      vertical-align: middle;
      -webkit-transform: scale(1);
      transform: scale(1);
      -webkit-transform-origin: 50% 50%;
      transform-origin: 50% 50%;
      z-index: 10001;
      transition: opacity 0.2s, -webkit-transform 0.3s;
      transition: transform 0.3s, opacity 0.2s;
      transition: transform 0.3s, opacity 0.2s, -webkit-transform 0.3s;
    }
    @media (max-width: 500px) {
      .swal-modal {
        width: calc(100% - 20px);
      }
    }
    @-webkit-keyframes showSweetAlert {
      0% {
        -webkit-transform: scale(1);
        transform: scale(1);
      }
      1% {
        -webkit-transform: scale(0.5);
        transform: scale(0.5);
      }
      45% {
        -webkit-transform: scale(1.05);
        transform: scale(1.05);
      }
      80% {
        -webkit-transform: scale(0.95);
        transform: scale(0.95);
      }
      to {
        -webkit-transform: scale(1);
        transform: scale(1);
      }
    }
    @keyframes showSweetAlert {
      0% {
        -webkit-transform: scale(1);
        transform: scale(1);
      }
      1% {
        -webkit-transform: scale(0.5);
        transform: scale(0.5);
      }
      45% {
        -webkit-transform: scale(1.05);
        transform: scale(1.05);
      }
      80% {
        -webkit-transform: scale(0.95);
        transform: scale(0.95);
      }
      to {
        -webkit-transform: scale(1);
        transform: scale(1);
      }
    }
  </style>
  <style>
    .action-link[data-v-1552a5b6] {
      cursor: pointer;
    }
  </style>
  <style>
    .action-link[data-v-397d14ca] {
      cursor: pointer;
    }
  </style>
  <style>
    .action-link[data-v-49962cc0] {
      cursor: pointer;
    }
  </style>
  <style>
    :root {
      --theme-50: #eff4ff;
      --theme-100: #dfeaff;
      --theme-500: #2563eb;
      --theme-700: #004eeb;
      --theme-800: #0040c1;
      --theme-900: #00359e;
      --theme-soft-rgb: 239, 244, 255;
      --theme-strong-rgb: 0, 64, 193;
      --sidebar-ink: #103a55;
      --sidebar-soft: #64748b;
      --sidebar-border: rgba(15, 23, 42, 0.08);
      --sidebar-glow: rgba(13, 148, 185, 0.16);
      --sidebar-active-start: #0040c1;
      --sidebar-active-end: #004eeb;
      --theme-card-shadow: rgba(0, 64, 193, 0.18);
    }

    body.skin-purple {
      --theme-50: #f5f3ff;
      --theme-100: #ede9fe;
      --theme-500: #7c3aed;
      --theme-700: #5925dc;
      --theme-800: #4a1fb8;
      --theme-900: #3e1c96;
      --theme-soft-rgb: 245, 243, 255;
      --theme-strong-rgb: 74, 31, 184;
      --sidebar-ink: #31115d;
      --sidebar-glow: rgba(124, 58, 237, 0.16);
      --sidebar-active-start: #4a1fb8;
      --sidebar-active-end: #7c3aed;
      --theme-card-shadow: rgba(74, 31, 184, 0.18);
    }

    body.skin-green {
      --theme-50: #ecfdf3;
      --theme-100: #d1fadf;
      --theme-500: #17b26a;
      --theme-700: #067647;
      --theme-800: #085d3a;
      --theme-900: #074d31;
      --theme-soft-rgb: 236, 253, 243;
      --theme-strong-rgb: 8, 93, 58;
      --sidebar-ink: #063b25;
      --sidebar-glow: rgba(23, 178, 106, 0.16);
      --sidebar-active-start: #085d3a;
      --sidebar-active-end: #17b26a;
      --theme-card-shadow: rgba(8, 93, 58, 0.18);
    }

    body.skin-red {
      --theme-50: #fef3f2;
      --theme-100: #fee4e2;
      --theme-500: #f04438;
      --theme-700: #b42318;
      --theme-800: #912018;
      --theme-900: #7a271a;
      --theme-soft-rgb: 254, 243, 242;
      --theme-strong-rgb: 145, 32, 24;
      --sidebar-ink: #60140f;
      --sidebar-glow: rgba(240, 68, 56, 0.16);
      --sidebar-active-start: #912018;
      --sidebar-active-end: #f04438;
      --theme-card-shadow: rgba(145, 32, 24, 0.18);
    }

    body.skin-yellow {
      --theme-50: #fffaeb;
      --theme-100: #fef0c7;
      --theme-500: #f79009;
      --theme-700: #b54708;
      --theme-800: #93370d;
      --theme-900: #7a2e0e;
      --theme-soft-rgb: 255, 250, 235;
      --theme-strong-rgb: 147, 55, 13;
      --sidebar-ink: #5d240b;
      --sidebar-glow: rgba(247, 144, 9, 0.18);
      --sidebar-active-start: #93370d;
      --sidebar-active-end: #f79009;
      --theme-card-shadow: rgba(147, 55, 13, 0.18);
    }

    body.skin-orange {
      --theme-50: #fff6ed;
      --theme-100: #ffedd5;
      --theme-500: #f38744;
      --theme-700: #dd6b20;
      --theme-800: #932f19;
      --theme-900: #772917;
      --theme-soft-rgb: 255, 246, 237;
      --theme-strong-rgb: 147, 47, 25;
      --sidebar-ink: #5a2316;
      --sidebar-glow: rgba(243, 135, 68, 0.18);
      --sidebar-active-start: #932f19;
      --sidebar-active-end: #f38744;
      --theme-card-shadow: rgba(147, 47, 25, 0.18);
    }

    body.skin-sky {
      --theme-50: #f0f9ff;
      --theme-100: #e0f2fe;
      --theme-500: #0ba5ec;
      --theme-700: #026aa2;
      --theme-800: #065986;
      --theme-900: #0b4a6f;
      --theme-soft-rgb: 240, 249, 255;
      --theme-strong-rgb: 6, 89, 134;
      --sidebar-ink: #12344d;
      --sidebar-glow: rgba(11, 165, 236, 0.16);
      --sidebar-active-start: #065986;
      --sidebar-active-end: #0ba5ec;
      --theme-card-shadow: rgba(6, 89, 134, 0.18);
    }

    .side-bar.app-sidebar {
      background:
        radial-gradient(circle at top left, rgba(var(--theme-strong-rgb), 0.16), transparent 34%),
        linear-gradient(180deg, #f8fcff 0%, #ffffff 16%, #f5f9fc 100%);
      border-right: 1px solid var(--sidebar-border);
      box-shadow: 18px 0 44px rgba(15, 23, 42, 0.07);
    }

    .sidebar-brand {
      position: relative;
      min-height: 88px;
      padding: 18px 16px;
      overflow: hidden;
      text-decoration: none;
    }

    .sidebar-brand::after {
      position: absolute;
      inset: 0;
      content: "";
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0));
      pointer-events: none;
    }

    .sidebar-brand-inner {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: center;
      gap: 14px;
      width: 100%;
    }

    .sidebar-brand-mark {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 52px;
      height: 52px;
      border-radius: 18px;
      background: rgba(255, 255, 255, 0.14);
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
      backdrop-filter: blur(8px);
      flex-shrink: 0;
    }

    .sidebar-brand-mark img {
      width: 34px;
      height: 34px;
      object-fit: contain;
    }

    .sidebar-brand-mark.sidebar-brand-mark--uploaded {
      width: 118px;
      height: 54px;
      padding: 6px 10px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.96);
      box-shadow: 0 10px 26px rgba(6, 32, 56, 0.18);
    }

    .sidebar-brand-mark.sidebar-brand-mark--uploaded img {
      width: 100%;
      height: 100%;
    }

    .sidebar-brand-copy {
      min-width: 0;
    }

    .sidebar-brand-eyebrow {
      display: block;
      margin-bottom: 2px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.7);
    }

    .side-bar-heading {
      margin: 0;
      display: flex;
      align-items: center;
      gap: 8px;
      line-height: 1.15;
      letter-spacing: -0.02em;
    }

    .sidebar-status-dot {
      box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.18);
      flex-shrink: 0;
    }

    #side-bar.sidebar-menu-shell {
      padding: 16px 12px 20px;
      scrollbar-width: thin;
      scrollbar-color: rgba(148, 163, 184, 0.35) transparent;
    }

    #side-bar.sidebar-menu-shell::-webkit-scrollbar {
      width: 6px;
    }

    #side-bar.sidebar-menu-shell::-webkit-scrollbar-thumb {
      background: rgba(148, 163, 184, 0.35);
      border-radius: 999px;
    }

    .sidebar-footer-actions {
      display: grid;
      gap: 10px;
      padding: 14px 12px 16px;
      border-top: 1px solid var(--sidebar-border);
      border-right: 1px solid var(--sidebar-border);
      background:
        linear-gradient(180deg, rgba(255, 255, 255, 0.7), rgba(var(--theme-soft-rgb), 0.52));
      box-shadow: 0 -10px 24px rgba(15, 23, 42, 0.04);
    }

    .sidebar-footer-head {
      display: grid;
      gap: 4px;
      padding: 2px 4px 2px;
    }

    .sidebar-footer-eyebrow {
      color: var(--sidebar-soft);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 0.18em;
      text-transform: uppercase;
    }

    .sidebar-footer-note {
      margin: 0;
      color: #64748b;
      font-size: 12px;
      line-height: 1.4;
    }

    .sidebar-footer-action {
      display: flex;
      align-items: center;
      gap: 12px;
      width: 100%;
      min-height: 56px;
      padding: 12px 14px;
      border: 1px solid rgba(var(--theme-strong-rgb), 0.12);
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.92);
      color: var(--sidebar-ink);
      text-decoration: none;
      box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05);
      transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background 0.18s ease;
    }

    .sidebar-footer-action:hover,
    .sidebar-footer-action:focus {
      color: var(--sidebar-ink);
      text-decoration: none;
      transform: translateY(-1px);
      border-color: rgba(var(--theme-strong-rgb), 0.2);
      box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
    }

    .sidebar-footer-action__icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: rgba(var(--theme-soft-rgb), 0.88);
      color: var(--theme-800);
      flex-shrink: 0;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
    }

    .sidebar-footer-action svg {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
    }

    .sidebar-footer-action__copy {
      display: grid;
      gap: 2px;
      min-width: 0;
    }

    .sidebar-footer-action__title {
      color: inherit;
      font-size: 0.92rem;
      font-weight: 700;
      letter-spacing: 0.01em;
      line-height: 1.1;
    }

    .sidebar-footer-action__meta {
      color: #64748b;
      font-size: 11px;
      font-weight: 500;
      line-height: 1.35;
    }

    .sidebar-footer-action--primary {
      border-color: rgba(var(--theme-strong-rgb), 0.24);
      background: linear-gradient(135deg, var(--theme-800), var(--theme-500));
      color: #fff;
      box-shadow: 0 16px 34px rgba(var(--theme-strong-rgb), 0.22);
    }

    .sidebar-footer-action--primary:hover,
    .sidebar-footer-action--primary:focus {
      color: #fff;
      border-color: rgba(var(--theme-strong-rgb), 0.3);
      box-shadow: 0 20px 36px rgba(var(--theme-strong-rgb), 0.28);
    }

    .sidebar-footer-action--primary .sidebar-footer-action__icon {
      background: rgba(255, 255, 255, 0.16);
      color: #fff;
      box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22);
    }

    .sidebar-footer-action--primary .sidebar-footer-action__meta {
      color: rgba(255, 255, 255, 0.78);
    }

    .sidebar-footer-action--active {
      border-color: rgba(var(--theme-strong-rgb), 0.24);
      background: linear-gradient(180deg, rgba(var(--theme-soft-rgb), 0.9), rgba(255, 255, 255, 0.96));
      box-shadow: 0 16px 30px rgba(var(--theme-strong-rgb), 0.08);
    }

    .sidebar-menu-header {
      padding: 8px 14px 6px;
      color: var(--sidebar-soft);
      font-size: 11px;
      letter-spacing: 0.18em;
    }

    .sidebar-menu-divider {
      height: 1px;
      margin: 8px 12px;
      background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.32), transparent);
    }

    .sidebar-menu-group {
      margin-bottom: 6px;
    }

    .sidebar-menu-link {
      position: relative;
      border: 1px solid transparent;
      color: #475569;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0);
    }

    .sidebar-menu-link i,
    .sidebar-menu-link svg {
      color: var(--theme-800);
      opacity: 0.9;
      transition: color 0.2s ease, opacity 0.2s ease, transform 0.2s ease;
      flex-shrink: 0;
    }

    .sidebar-menu-link:hover,
    .sidebar-menu-link:focus {
      border-color: rgba(var(--theme-strong-rgb), 0.08);
      background: rgba(var(--theme-soft-rgb), 0.82);
      box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
      transform: translateX(3px);
      text-decoration: none;
    }

    .sidebar-menu-link.is-active,
    .sidebar-menu-group.is-open > .sidebar-menu-link {
      border-color: rgba(var(--theme-strong-rgb), 0.18);
      background: linear-gradient(135deg, var(--sidebar-active-start), var(--sidebar-active-end));
      color: #fff !important;
      box-shadow: 0 16px 30px var(--theme-card-shadow);
    }

    .sidebar-menu-link.is-active i,
    .sidebar-menu-link.is-active svg,
    .sidebar-menu-group.is-open > .sidebar-menu-link i,
    .sidebar-menu-group.is-open > .sidebar-menu-link svg {
      color: #fff;
      opacity: 1;
    }

    .sidebar-menu-toggle .svg {
      transition: transform 0.2s ease;
    }

    .sidebar-submenu {
      margin: 8px 0 12px 4px !important;
      padding: 4px 0 2px 22px !important;
    }

    .sidebar-submenu-track {
      left: 9px !important;
      width: 2px !important;
      border-radius: 999px;
      background: linear-gradient(180deg, rgba(var(--theme-strong-rgb), 0.65), rgba(var(--theme-strong-rgb), 0.08)) !important;
    }

    .sidebar-submenu-list {
      display: grid;
      gap: 6px;
    }

    .sidebar-submenu-link {
      position: relative;
      padding: 8px 12px 8px 14px;
      border-radius: 14px;
      color: #5b677b;
      text-decoration: none;
    }

    .sidebar-submenu-link::before {
      position: absolute;
      top: 50%;
      left: -10px;
      width: 8px;
      height: 2px;
      border-radius: 999px;
      content: "";
      background: rgba(var(--theme-strong-rgb), 0.45);
      transform: translateY(-50%);
    }

    .sidebar-submenu-link i,
    .sidebar-submenu-link svg {
      color: var(--theme-700);
    }

    .sidebar-submenu-link:hover {
      background: rgba(var(--theme-soft-rgb), 0.82);
      color: #0f172a;
      text-decoration: none;
      transform: translateX(2px);
    }

    .sidebar-submenu-link.is-active {
      background: rgba(var(--theme-soft-rgb), 0.98);
      color: var(--sidebar-ink);
      font-weight: 700;
    }

    .sidebar-submenu-link.is-active::before {
      width: 12px;
      background: linear-gradient(90deg, var(--sidebar-active-start), var(--sidebar-active-end));
    }

    .theme-scheme-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 14px;
      margin-top: 8px;
    }

    .theme-scheme-input {
      position: absolute;
      opacity: 0;
      pointer-events: none;
    }

    .theme-scheme-card {
      display: flex;
      flex-direction: column;
      gap: 12px;
      min-height: 180px;
      padding: 16px;
      border: 1px solid #dfe6ee;
      border-radius: 18px;
      background: linear-gradient(180deg, #fff, #f8fafc);
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
      cursor: pointer;
      transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .theme-scheme-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.09);
      border-color: #c8d5e3;
    }

    .theme-scheme-input:checked + .theme-scheme-card {
      border-color: var(--scheme-strong);
      box-shadow: 0 18px 38px rgba(15, 23, 42, 0.12);
      background: linear-gradient(180deg, var(--scheme-soft), #ffffff);
    }

    .theme-scheme-card__top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
    }

    .theme-scheme-card__meta {
      display: flex;
      flex-direction: column;
      gap: 2px;
      min-width: 0;
    }

    .theme-scheme-card__title {
      color: #111827;
      font-size: 15px;
      font-weight: 700;
      line-height: 1.2;
    }

    .theme-scheme-card__key {
      color: #64748b;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .theme-scheme-card__check {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 999px;
      background: #eef2f7;
      color: transparent;
      flex-shrink: 0;
      transition: background-color 0.18s ease, color 0.18s ease;
    }

    .theme-scheme-input:checked + .theme-scheme-card .theme-scheme-card__check {
      background: var(--scheme-strong);
      color: #fff;
    }

    .theme-scheme-card__swatches {
      display: flex;
      gap: 8px;
    }

    .theme-scheme-card__swatch {
      display: inline-flex;
      width: 26px;
      height: 26px;
      border-radius: 999px;
      border: 2px solid rgba(255, 255, 255, 0.92);
      box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
    }

    .theme-scheme-card__preview {
      position: relative;
      height: 62px;
      border-radius: 14px;
      overflow: hidden;
      background: #f8fafc;
      border: 1px solid rgba(15, 23, 42, 0.06);
    }

    .theme-scheme-card__preview-bar {
      position: absolute;
      inset: 0 0 auto 0;
      height: 20px;
    }

    .theme-scheme-card__preview-chip {
      position: absolute;
      top: 28px;
      left: 12px;
      width: 52px;
      height: 10px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.9);
    }

    .theme-scheme-card__preview-surface {
      position: absolute;
      right: 12px;
      bottom: 10px;
      width: 74px;
      height: 26px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.98);
      border: 1px solid rgba(15, 23, 42, 0.08);
      box-shadow: 0 6px 14px rgba(15, 23, 42, 0.1);
    }

    .theme-scheme-card__preview--primary .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #0040c1, #004eeb);
    }

    .theme-scheme-card__preview--purple .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #4a1fb8, #7c3aed);
    }

    .theme-scheme-card__preview--green .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #085d3a, #17b26a);
    }

    .theme-scheme-card__preview--red .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #912018, #f04438);
    }

    .theme-scheme-card__preview--yellow .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #93370d, #f79009);
    }

    .theme-scheme-card__preview--orange .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #932f19, #f38744);
    }

    .theme-scheme-card__preview--sky .theme-scheme-card__preview-bar {
      background: linear-gradient(90deg, #065986, #0ba5ec);
    }

    .theme-scheme-card__description {
      color: #64748b;
      font-size: 13px;
      line-height: 1.45;
    }

    .btn-primary,
    .btn-success,
    .btn-info,
    .swal-button--confirm {
      color: #fff;
      border-color: var(--theme-800);
      background: linear-gradient(135deg, var(--theme-800), var(--theme-700));
      box-shadow: 0 14px 28px rgba(var(--theme-strong-rgb), 0.16);
    }

    .btn-primary:hover,
    .btn-success:hover,
    .btn-info:hover,
    .btn-primary:active,
    .btn-success:active,
    .btn-info:active,
    .btn-primary.active,
    .btn-success.active,
    .btn-info.active,
    .btn-primary:focus,
    .btn-success:focus,
    .btn-info:focus,
    .btn-primary.focus,
    .btn-success.focus,
    .btn-info.focus,
    .open > .dropdown-toggle.btn-primary,
    .open > .dropdown-toggle.btn-success,
    .open > .dropdown-toggle.btn-info,
    .swal-button--confirm:hover,
    .swal-button--confirm:focus {
      color: #fff;
      border-color: var(--theme-900);
      background: linear-gradient(135deg, var(--theme-900), var(--theme-800));
      box-shadow: 0 18px 34px rgba(var(--theme-strong-rgb), 0.2);
    }

    .btn-primary.disabled,
    .btn-success.disabled,
    .btn-info.disabled,
    .btn-primary[disabled],
    .btn-success[disabled],
    .btn-info[disabled],
    fieldset[disabled] .btn-primary,
    fieldset[disabled] .btn-success,
    fieldset[disabled] .btn-info {
      border-color: rgba(var(--theme-strong-rgb), 0.38);
      background: linear-gradient(135deg, rgba(var(--theme-strong-rgb), 0.52), rgba(var(--theme-strong-rgb), 0.42));
      box-shadow: none;
    }

    .btn-primary .badge,
    .btn-success .badge,
    .btn-info .badge {
      color: var(--theme-800);
    }

    .tw-dw-btn-primary:not(.tw-dw-btn-outline),
    .tw-dw-btn-success:not(.tw-dw-btn-outline),
    .tw-dw-btn-info:not(.tw-dw-btn-outline),
    .tw-dw-btn-accent:not(.tw-dw-btn-outline) {
      color: #fff !important;
      border-color: var(--theme-800) !important;
      background: linear-gradient(135deg, var(--theme-800), var(--theme-700)) !important;
      box-shadow: 0 14px 28px rgba(var(--theme-strong-rgb), 0.16);
    }

    .tw-dw-btn-primary:not(.tw-dw-btn-outline):hover,
    .tw-dw-btn-success:not(.tw-dw-btn-outline):hover,
    .tw-dw-btn-info:not(.tw-dw-btn-outline):hover,
    .tw-dw-btn-accent:not(.tw-dw-btn-outline):hover,
    .tw-dw-btn-primary:not(.tw-dw-btn-outline):focus,
    .tw-dw-btn-success:not(.tw-dw-btn-outline):focus,
    .tw-dw-btn-info:not(.tw-dw-btn-outline):focus,
    .tw-dw-btn-accent:not(.tw-dw-btn-outline):focus {
      color: #fff !important;
      border-color: var(--theme-900) !important;
      background: linear-gradient(135deg, var(--theme-900), var(--theme-800)) !important;
      box-shadow: 0 18px 34px rgba(var(--theme-strong-rgb), 0.2);
    }

    .tw-dw-btn-outline.tw-dw-btn-primary,
    .tw-dw-btn-outline.tw-dw-btn-success,
    .tw-dw-btn-outline.tw-dw-btn-info,
    .tw-dw-btn-outline.tw-dw-btn-accent,
    .dataTables_wrapper .dt-buttons .btn,
    .dt-buttons .btn {
      color: var(--theme-800) !important;
      border-color: rgba(var(--theme-strong-rgb), 0.16) !important;
      background: rgba(var(--theme-soft-rgb), 0.9) !important;
      box-shadow: 0 10px 22px rgba(var(--theme-strong-rgb), 0.08);
    }

    .tw-dw-btn-outline.tw-dw-btn-primary:hover,
    .tw-dw-btn-outline.tw-dw-btn-success:hover,
    .tw-dw-btn-outline.tw-dw-btn-info:hover,
    .tw-dw-btn-outline.tw-dw-btn-accent:hover,
    .tw-dw-btn-outline.tw-dw-btn-primary:focus,
    .tw-dw-btn-outline.tw-dw-btn-success:focus,
    .tw-dw-btn-outline.tw-dw-btn-info:focus,
    .tw-dw-btn-outline.tw-dw-btn-accent:focus,
    .dataTables_wrapper .dt-buttons .btn:hover,
    .dataTables_wrapper .dt-buttons .btn:focus,
    .dt-buttons .btn:hover,
    .dt-buttons .btn:focus {
      color: #fff !important;
      border-color: var(--theme-800) !important;
      background: linear-gradient(135deg, var(--theme-800), var(--theme-700)) !important;
      box-shadow: 0 16px 30px rgba(var(--theme-strong-rgb), 0.18);
    }

    .btn-app {
      border-radius: 18px;
      border: 1px solid rgba(var(--theme-strong-rgb), 0.08);
      border-top: 3px solid var(--theme-700);
      color: var(--theme-800);
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }

    .btn-app:hover,
    .btn-app:focus {
      color: var(--theme-900);
      border-color: rgba(var(--theme-strong-rgb), 0.16);
      background: rgba(var(--theme-soft-rgb), 0.88);
      box-shadow: 0 16px 28px rgba(var(--theme-strong-rgb), 0.12);
    }

    .btn-app > .fa,
    .btn-app > .fas,
    .btn-app > .far,
    .btn-app > .glyphicon,
    .btn-app > .ion {
      color: var(--theme-700);
    }

    .pagination > .active > a,
    .pagination > .active > span,
    .pagination > .active > a:hover,
    .pagination > .active > span:hover,
    .pagination > .active > a:focus,
    .pagination > .active > span:focus,
    .page-item.active .page-link {
      color: #fff;
      border-color: var(--theme-800);
      background: linear-gradient(135deg, var(--theme-800), var(--theme-700));
      box-shadow: 0 10px 20px rgba(var(--theme-strong-rgb), 0.16);
    }

    .btn-primary:focus,
    .btn-success:focus,
    .btn-info:focus,
    .tw-dw-btn-primary:focus,
    .tw-dw-btn-success:focus,
    .tw-dw-btn-info:focus,
    .tw-dw-btn-accent:focus,
    .dt-buttons .btn:focus,
    .page-item.active .page-link:focus {
      outline: none;
      box-shadow:
        0 0 0 3px rgba(var(--theme-soft-rgb), 0.9),
        0 0 0 6px rgba(var(--theme-strong-rgb), 0.16);
    }

    @media (max-width: 991px) {
      .side-bar.app-sidebar {
        border-radius: 0 24px 24px 0;
        overflow: hidden;
      }
    }
  </style>
