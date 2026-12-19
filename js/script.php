/* Smooth change between floating pill and full-width bar */
.pw-header { transition: padding-top .35s ease; }
.pw-header .container { transition: max-width .35s ease, padding .35s ease; }
.pw-nav {
  transition: border-radius .35s ease, background .35s ease,
              padding .35s ease, border-color .35s ease;
}

/* After scrolling: full-width bar attached to the top */
.pw-header.is-scrolled { padding-top: 0; }
.pw-header.is-scrolled .container {
  max-width: 100%;
  padding-inline: 0;
}
.pw-header.is-scrolled .pw-nav {
  border-radius: 0;
  border-width: 0 0 1px 0;                 /* only a thin bottom line */
  padding: 8px clamp(20px, 5vw, 80px);
  background: rgba(28, 22, 26, .9);
}
.pw-header.is-scrolled .navbar-brand img { height: 40px; }