/* ---------- Sidebar trigger + connection (jQuery) ---------- */
/*(function($){
  'use strict';

  $(function(){

    // Elements / selectors (customize if your markup differs)
    var $body     = $('body');
    var $sidebar  = $('.horizontal-sidebar').length ? $('.horizontal-sidebar') : $('#slicknav-mobile');
    var $overlay  = $('.sidebar-overlay');
    var $toggler  = $('.sidebar-toggler'); // header burger
    var $sidebarClose = $sidebar.find('.sidebar-close');

    // If no toggler, create one and prepend to .navbar-flex (defensive)
    if (!$toggler.length) {
      var $navbarFlex = $('.navbar-flex').first();
      $toggler = $('<a href="#" class="sidebar-toggler" id="sidebarToggler" aria-label="Open menu" aria-expanded="false"><i class="fas fa-bars"></i></a>');
      if ($navbarFlex.length) $navbarFlex.prepend($toggler);
      else $('body').prepend($toggler);
    }

    // defensive: if overlay doesn't exist, create and append to body
    if (!$overlay.length) {
      $overlay = $('<div class="sidebar-overlay"></div>').appendTo('body');
    }

    // Start collapsed
    if ($sidebar.length && !$sidebar.hasClass('collapsed')) {
      $sidebar.addClass('collapsed');
    }

    // Helpers
    function openSidebar(){
      if (!$sidebar.length) return;
      $sidebar.removeClass('collapsed').attr('aria-hidden','false');
      $overlay.addClass('active').attr('aria-hidden','false');
      $body.addClass('sidebar-open');
      $toggler.attr('aria-expanded','true');
      // focus first focusable element for accessibility
      setTimeout(function(){
        $sidebar.find('a, button').filter(':visible').first().focus();
      }, 200);
    }

    function closeSidebar(){
      if (!$sidebar.length) return;
      $sidebar.addClass('collapsed').attr('aria-hidden','true');
      $overlay.removeClass('active').attr('aria-hidden','true');
      $body.removeClass('sidebar-open');
      $toggler.attr('aria-expanded','false');
    }

    function toggleSidebar(){
      if (!$sidebar.length) return;
      if ($sidebar.hasClass('collapsed')) openSidebar();
      else closeSidebar();
    }

    // Bind header toggler
    $toggler.off('click.sidebar').on('click.sidebar', function(e){
      e.preventDefault();
      e.stopPropagation();
      toggleSidebar();
    });

    // Overlay click closes sidebar
    $overlay.off('click.sidebarOverlay').on('click.sidebarOverlay', function(e){
      e.preventDefault();
      closeSidebar();
    });

    // Close button inside sidebar
    if ($sidebarClose.length) {
      $sidebarClose.off('click.sidebarClose').on('click.sidebarClose', function(e){
        e.preventDefault();
        closeSidebar();
      });
    }

    // Close on ESC
    $(document).off('keydown.sidebarEsc').on('keydown.sidebarEsc', function(e){
      if (e.key === 'Escape' || e.keyCode === 27) {
        closeSidebar();
      }
    });

    // Close on clicking a navigation link (except when it's a dropdown toggle)
    $sidebar.on('click', 'a', function(e){
      var $link = $(this);
      // if this link toggles a submenu, don't close
      var $parent = $link.closest('.nav-item, .has-dropdown');
      if ($parent.length && $parent.find('.dropdown-content').length && $link.hasClass('dropdown-toggle')) {
        // handled by dropdown handler below
        return;
      }
      // otherwise close (helps navigate to page and hide menu)
      closeSidebar();
    });

    // Dropdown toggles inside sidebar (mobile behavior)
    $sidebar.find('.has-dropdown, .nav-item.has-dropdown').each(function(){
      var $navItem = $(this);
      var $toggle = $navItem.find('> .nav-link.dropdown-toggle, > a.dropdown-toggle').first();
      if (!$toggle.length) $toggle = $navItem.find('> a, > .nav-link').first();
      var $submenu = $navItem.find('> .dropdown-content, > ul, > .submenu').first();

      if ($submenu.length && $toggle.length) {
        $submenu.hide();
        $navItem.removeClass('dropdown-open');
        $toggle.attr('aria-haspopup','true').attr('aria-expanded','false');

        $toggle.off('click.sidebarDropdown').on('click.sidebarDropdown', function(e){
          // allow ctrl/meta/shift to still open in new tab
          if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
          e.preventDefault();
          e.stopPropagation();

          // close siblings
          $navItem.siblings('.dropdown-open').each(function(){
            $(this).removeClass('dropdown-open')
              .find('> .dropdown-content, > ul, > .submenu').slideUp(180)
              .end().find('> .nav-link, > a').attr('aria-expanded','false');
          });

          if ($navItem.hasClass('dropdown-open')) {
            $submenu.slideUp(160, function(){ $navItem.removeClass('dropdown-open'); });
            $toggle.attr('aria-expanded','false');
          } else {
            $submenu.slideDown(200, function(){ $navItem.addClass('dropdown-open'); });
            $toggle.attr('aria-expanded','true');
          }
        });
      }
    });

    // On window resize > 991 close mobile sidebar (switching to desktop layout)
    $(window).off('resize.sidebarResponsive').on('resize.sidebarResponsive', function(){
      if (window.innerWidth > 991) {
        closeSidebar();
      }
    });

    // click outside sidebar closes it (but ignore clicks on toggler)
    $(document).on('click.sidebarOutside', function(e){
      if (!$sidebar.length) return;
      var $target = $(e.target);
      if ($sidebar.hasClass('collapsed')) return;
      if ($target.closest($sidebar).length) return;
      if ($target.closest($toggler).length) return;
      closeSidebar();
    });

  }); // document ready

})(jQuery);*/
/*$(window).on('scroll', function(event) {
  var scrollValue = $(window).scrollTop();
  if (scrollValue > 70) {
       $('.header_menu').addClass('fixed-top animated slideInDown');
  } else{
    $('.header_menu').removeClass('fixed-top animated slideInDown');
  } 
});



"use strict";*/


/*======== Doucument Ready Function =========*/
/*jQuery(document).ready(function () {

    // slicknav
  /**
   * Slicknav - a Mobile Menu
   */
  /*var $slicknav_label;
  $('.responsive-menu').slicknav({
    duration: 500,
    easingOpen: 'easeInExpo',
    easingClose: 'easeOutExpo',
    closedSymbol: '<i class="fa fa-plus"></i>',
    openedSymbol: '<i class="fa fa-minus"></i>',
    prependTo: '#slicknav-mobile',
    allowParentLinks: true,
    label:"" 
  });

  var $slicknav_label;
  $('#responsive-menu').slicknav({
    duration: 500,
    easingOpen: 'easeInExpo',
    easingClose: 'easeOutExpo',
    closedSymbol: '<i class="fa fa-plus"></i>',
    openedSymbol: '<i class="fa fa-minus"></i>',
    prependTo: '#slicknav-mobile',
    allowParentLinks: true,
    label:"" 
  });

  
  /**
   * Sticky Header
   */
      
  /*$(window).scroll(function(){

    if( $(window).scrollTop() > 10 ){

      $('.navbar').addClass('navbar-sticky-in')

    } else {
      $('.navbar').removeClass('navbar-sticky-in')
    }

  })
  
  /**
   * Main Menu Slide Down Effect
   */
   
  /*var selected = $('#navbar li');
  // Mouse-enter dropdown
  selected.on("mouseenter", function() {
      $(this).find('ul').first().stop(true, true).delay(350).slideDown(500, 'easeInOutQuad');
  });

  // Mouse-leave dropdown
  selected.on("mouseleave", function() {
      $(this).find('ul').first().stop(true, true).delay(100).slideUp(150, 'easeInOutQuad');
  });

  /**
   *  Arrow for Menu has sub-menu
   */
  /*if ($(window).width() > 992) {
    $(".navbar-arrow ul ul > li").has("ul").children("a").append("<i class='arrow-indicator fa fa-angle-right'></i>");
  }

});


(function(){

  var doc = document.documentElement;
  var w   = window;

  /*
  define four variables: curScroll, prevScroll, curDirection, prevDirection
  */

  /*var curScroll;
  var prevScroll = w.scrollY || doc.scrollTop;
  var curDirection = 0;
  var prevDirection = 0;

  /*
  how it works:
  -------------
  create a scroll event listener
  create function to check scroll position on each scroll event,
  compare curScroll and prevScroll values to find the scroll direction
  scroll up - 1, scroll down - 2, initial - 0
  then set the direction value to curDirection
  compare curDirection and prevDirection
  if it is different, call a function to show or hide the header
  example:
  step 1: user scrolls down: curDirection 2, prevDirection 0 > hide header
  step 2: user scrolls down again: curDirection 2, prevDirection 2 > already hidden, do nothing
  step 3: user scrolls up: curDirection 1, prevDirection 2 > show header
  */

  /*var header = document.getElementById('header_menu');
  var toggled;
  var threshold = 200;

  var checkScroll = function() {
      curScroll = w.scrollY || doc.scrollTop;
      if(curScroll > prevScroll) {
          // scrolled down
          curDirection = 2;
      }
      else {
          //scrolled up
          curDirection = 1;
      }

      if(curDirection !== prevDirection) {
          toggled = toggleHeader();
      }

      prevScroll = curScroll;
      if(toggled) {
          prevDirection = curDirection;
      }
  };

  var toggleHeader = function() { 
      toggled = true;
      if(curDirection === 2 && curScroll > threshold) {
          header.classList.add('hide');
          jQuery('.sticky1').addClass('tab-sticky');
      }
      else if (curDirection === 1) {
          header.classList.remove('hide');
          jQuery('.sticky1').removeClass('tab-sticky');
      }
      else {
          toggled = false;
      }
      return toggled;
  };

  window.addEventListener('scroll', checkScroll);

})();*/



(function($){
  'use strict';

  $(function(){

    /* ========== Cached selectors & state ========== */
    var $window = $(window);
    var $document = $(document);
    var $body = $('body');
    var $headerMenu = $('.header_menu');         // gets .fixed-top .animated
    var $navbar = $('.navbar');                  // gets .navbar-sticky-in
    var headerEl = document.getElementById('header_menu'); // used by direction-based hide/show
    var prevScroll = window.scrollY || document.documentElement.scrollTop || 0;
    var prevDirection = 0; // 0 initial, 1 up, 2 down
    var threshold = 200;
    var toggled = false;

    /* ========== Main Menu Slide Down Effect (desktop) ========== */
    var $navbarItems = $('#navbar li');
    if ($navbarItems.length) {
      $navbarItems.on("mouseenter", function() {
        $(this).find('ul').first().stop(true, true).delay(350).slideDown(500, 'easeInOutQuad');
      });
      $navbarItems.on("mouseleave", function() {
        $(this).find('ul').first().stop(true, true).delay(100).slideUp(150, 'easeInOutQuad');
      });
    }

    // Arrow indicator for items with sub-menu on larger screens
    if ($(window).width() > 992) {
      $(".navbar-arrow ul ul > li").has("ul").children("a").append("<i class='arrow-indicator fa fa-angle-right'></i>");
    }

    /* ========== Scroll handling (consolidated) ========== */
    function toggleHeaderByDirection(curScroll, curDirection) {
      toggled = true;
      if (curDirection === 2 && curScroll > threshold) {
        // scrolled down & past threshold -> hide header
        if (headerEl) headerEl.classList.add('hide');
        $('.sticky1').addClass('tab-sticky');
      } else if (curDirection === 1) {
        // scrolled up -> show header
        if (headerEl) headerEl.classList.remove('hide');
        $('.sticky1').removeClass('tab-sticky');
      } else {
        toggled = false;
      }
      return toggled;
    }

    function onScrollHandler() {
      var scrollTop = $window.scrollTop();

      // add fixed-top + animated when > 70 (slideInDown removed)
      if (scrollTop > 70) {
        $headerMenu.addClass('fixed-top animated');
      } else {
        $headerMenu.removeClass('fixed-top animated');
      }

      // navbar sticky when > 10
      if (scrollTop > 10) {
        $navbar.addClass('navbar-sticky-in');
      } else {
        $navbar.removeClass('navbar-sticky-in');
      }

      // direction-based header hide/show
      var curScroll = window.scrollY || document.documentElement.scrollTop || scrollTop;
      var curDirection = (curScroll > prevScroll) ? 2 : 1; // 2 = down, 1 = up

      if (curDirection !== prevDirection) {
        var didToggle = toggleHeaderByDirection(curScroll, curDirection);
        if (didToggle) prevDirection = curDirection;
      }

      prevScroll = curScroll;
    }

    // attach a single scroll listener
    $window.on('scroll', onScrollHandler);
    // run once on init
    onScrollHandler();

    /* ========== Responsive / Sidebar (mobile) ========== */
    (function(){
      // NOTE: slicknav removed — only use .horizontal-sidebar as sidebar element
      var $sidebar  = $('.horizontal-sidebar');
      var $overlay  = $('.sidebar-overlay');
      var $toggler  = $('.sidebar-toggler');
      var $sidebarClose = $sidebar.find('.sidebar-close');

      // create toggler if missing (defensive)
      if (!$toggler.length) {
        var $navbarFlex = $('.navbar-flex').first();
        $toggler = $('<a href="#" class="sidebar-toggler" id="sidebarToggler" aria-label="Open menu" aria-expanded="false"><i class="fas fa-bars"></i></a>');
        if ($navbarFlex.length) $navbarFlex.prepend($toggler);
        else $body.prepend($toggler);
      }

      // ensure overlay exists
      if (!$overlay.length) {
        $overlay = $('<div class="sidebar-overlay"></div>').appendTo('body');
      }

      // If no sidebar element exists, create an empty container (defensive)
      if (!$sidebar.length) {
        $sidebar = $('<div class="horizontal-sidebar collapsed" aria-hidden="true"></div>').appendTo('body');
      }

      // Start collapsed
      if ($sidebar.length && !$sidebar.hasClass('collapsed')) {
        $sidebar.addClass('collapsed');
      }

      function openSidebar(){
        if (!$sidebar.length) return;
        $sidebar.removeClass('collapsed').attr('aria-hidden','false');
        $overlay.addClass('active').attr('aria-hidden','false');
        $body.addClass('sidebar-open');
        $toggler.attr('aria-expanded','true');
        setTimeout(function(){
          $sidebar.find('a, button').filter(':visible').first().focus();
        }, 200);
      }

      function closeSidebar(){
        if (!$sidebar.length) return;
        $sidebar.addClass('collapsed').attr('aria-hidden','true');
        $overlay.removeClass('active').attr('aria-hidden','true');
        $body.removeClass('sidebar-open');
        $toggler.attr('aria-expanded','false');
      }

      function toggleSidebar(){
        if (!$sidebar.length) return;
        if ($sidebar.hasClass('collapsed')) openSidebar();
        else closeSidebar();
      }

      // Bind handlers (namespaced)
      $toggler.off('click.sidebar').on('click.sidebar', function(e){
        e.preventDefault(); e.stopPropagation(); toggleSidebar();
      });

      $overlay.off('click.sidebarOverlay').on('click.sidebarOverlay', function(e){
        e.preventDefault(); closeSidebar();
      });

      if ($sidebarClose.length) {
        $sidebarClose.off('click.sidebarClose').on('click.sidebarClose', function(e){
          e.preventDefault(); closeSidebar();
        });
      }

      // Close on ESC
      $(document).off('keydown.sidebarEsc').on('keydown.sidebarEsc', function(e){
        if (e.key === 'Escape' || e.keyCode === 27) closeSidebar();
      });

      // Close when clicking a nav link (but not when link toggles submenu)
      $sidebar.on('click', 'a', function(e){
        var $link = $(this);
        var $parent = $link.closest('.nav-item, .has-dropdown');
        if ($parent.length && $parent.find('.dropdown-content').length && $link.hasClass('dropdown-toggle')) {
          return;
        }
        closeSidebar();
      });

      // Dropdown toggles inside sidebar (mobile)
      $sidebar.find('.has-dropdown, .nav-item.has-dropdown').each(function(){
        var $navItem = $(this);
        var $toggle = $navItem.find('> .nav-link.dropdown-toggle, > a.dropdown-toggle').first();
        if (!$toggle.length) $toggle = $navItem.find('> a, > .nav-link').first();
        var $submenu = $navItem.find('> .dropdown-content, > ul, > .submenu').first();

        if ($submenu.length && $toggle.length) {
          $submenu.hide();
          $navItem.removeClass('dropdown-open');
          $toggle.attr('aria-haspopup','true').attr('aria-expanded','false');

          $toggle.off('click.sidebarDropdown').on('click.sidebarDropdown', function(e){
            if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
            e.preventDefault(); e.stopPropagation();

            $navItem.siblings('.dropdown-open').each(function(){
              $(this).removeClass('dropdown-open')
                .find('> .dropdown-content, > ul, > .submenu').slideUp(180)
                .end().find('> .nav-link, > a').attr('aria-expanded','false');
            });

            if ($navItem.hasClass('dropdown-open')) {
              $submenu.slideUp(160, function(){ $navItem.removeClass('dropdown-open'); });
              $toggle.attr('aria-expanded','false');
            } else {
              $submenu.slideDown(200, function(){ $navItem.addClass('dropdown-open'); });
              $toggle.attr('aria-expanded','true');
            }
          });
        }
      });

      // close mobile sidebar when resizing to desktop
      $window.off('resize.sidebarResponsive').on('resize.sidebarResponsive', function(){
        if (window.innerWidth > 991) closeSidebar();
      });

      // click outside sidebar closes it (ignore clicks on toggler)
      $(document).on('click.sidebarOutside', function(e){
        if (!$sidebar.length) return;
        var $target = $(e.target);
        if ($sidebar.hasClass('collapsed')) return;
        if ($target.closest($sidebar).length) return;
        if ($target.closest($toggler).length) return;
        closeSidebar();
      });

    })(); // end sidebar IIFE

  }); // end jQuery ready

})(jQuery);



