(function($) {
  "use strict"; // Start of use strict

  function isMobile() {
    return $(window).width() < 768;
  }

  function openMobileSidebar() {
    var $sidebar = $('.sidebar');
    $sidebar.addClass('mobile-open').removeClass('toggled');
    $('body').addClass('sidebar-mobile-open').removeClass('sidebar-toggled');
    $('#sidebarBackdrop').addClass('show');
    $('body').css('overflow', 'hidden');
  }

  function closeMobileSidebar() {
    var $sidebar = $('.sidebar');
    $sidebar.removeClass('mobile-open');
    $('body').removeClass('sidebar-mobile-open');
    $('#sidebarBackdrop').removeClass('show');
    $('body').css('overflow', '');
  }

  function syncSidebarForViewport() {
    if (isMobile()) {
      // Default mobile: drawer tertutup, bersihkan state desktop/toggled bawaan SB Admin 2
      closeMobileSidebar();
      $('body').removeClass('sidebar-toggled');
      $('.sidebar').removeClass('toggled');
      $('.sidebar .collapse').collapse('hide');
    } else {
      // Kembali ke desktop: hapus state mobile drawer
      closeMobileSidebar();
      $('.sidebar').removeClass('mobile-open');
    }
  }

  // Toggle the side navigation
  $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
    e.preventDefault();
    if (isMobile()) {
      if ($('.sidebar').hasClass('mobile-open')) {
        closeMobileSidebar();
      } else {
        openMobileSidebar();
      }
      return;
    }

    $("body").toggleClass("sidebar-toggled");
    $(".sidebar").toggleClass("toggled");
    if ($(".sidebar").hasClass("toggled")) {
      $('.sidebar .collapse').collapse('hide');
    }
  });

  // Tutup drawer mobile
  $(document).on('click', '#sidebarBackdrop, #sidebarCloseMobile, .sidebar-close-mobile', function(e) {
    e.preventDefault();
    closeMobileSidebar();
  });

  // Tutup drawer saat link menu diklik di mobile
  $(document).on('click', '.sidebar .nav-link:not([data-toggle="collapse"])', function() {
    if (isMobile()) {
      closeMobileSidebar();
    }
  });

  // Close any open menu accordions when window is resized below 768px
  $(window).on('resize', function() {
    if (isMobile()) {
      $('.sidebar .collapse').collapse('hide');
      // jangan biarkan state "toggled" bawaan membuat strip ikon muncul
      $('body').removeClass('sidebar-toggled');
      $('.sidebar').removeClass('toggled');
      if (!$('.sidebar').hasClass('mobile-open')) {
        closeMobileSidebar();
      }
    } else {
      closeMobileSidebar();
    }
  });

  // State awal: mobile selalu tertutup
  syncSidebarForViewport();

  // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
  $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
    if ($(window).width() > 768) {
      var e0 = e.originalEvent,
        delta = e0.wheelDelta || -e0.detail;
      this.scrollTop += (delta < 0 ? 1 : -1) * 30;
      e.preventDefault();
    }
  });

  // Scroll to top button appear
  $(document).on('scroll', function() {
    var scrollDistance = $(this).scrollTop();
    if (scrollDistance > 100) {
      $('.scroll-to-top').fadeIn();
    } else {
      $('.scroll-to-top').fadeOut();
    }
  });

  // Smooth scrolling using jQuery easing
  $(document).on('click', 'a.scroll-to-top', function(e) {
    var $anchor = $(this);
    $('html, body').stop().animate({
      scrollTop: ($($anchor.attr('href')).offset().top)
    }, 1000, 'easeInOutExpo');
    e.preventDefault();
  });

})(jQuery); // End of use strict
