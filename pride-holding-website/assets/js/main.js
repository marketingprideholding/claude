/* Pride Group — homepage interactions (jQuery 3 + Bootstrap 5) */
(function ($) {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.documentElement.classList.add('js');

  $(function () {
    var $header = $('.site-header');

    /* Sticky header shadow */
    function onScroll() { $header.toggleClass('is-scrolled', $(window).scrollTop() > 8); }
    $(window).on('scroll', onScroll);
    onScroll();

    /* Close the mobile offcanvas after choosing a link */
    var offcanvasEl = document.getElementById('mobileNav');
    $('.js-close-nav').on('click', function () {
      var oc = bootstrap.Offcanvas.getInstance(offcanvasEl);
      if (oc) { oc.hide(); }
    });

    /* Desktop dropdown parents: allow clicking through when opened by hover */
    $('.navbar .dropdown').on('mouseleave', function () {
      var toggle = $(this).find('[data-bs-toggle="dropdown"]')[0];
      var dd = bootstrap.Dropdown.getInstance(toggle);
      if (dd) { dd.hide(); }
    });

    /* Company sector filter */
    var $chips = $('.filters .chip');
    var $cols = $('#companyGrid .company-col');
    $chips.on('click', function () {
      var filter = $(this).data('filter');
      $chips.removeClass('active').attr('aria-pressed', 'false');
      $(this).addClass('active').attr('aria-pressed', 'true');
      $cols.each(function () {
        var sector = $(this).data('sector');
        var show = filter === 'all' || sector === filter;
        $(this).toggleClass('is-hidden', !show);
      });
      $('#companyGrid').scrollLeft(0);
    });

    /* Count-up on the key facts (numbers already render server-side) */
    function countUp($el) {
      var raw = String($el.data('target'));
      var target = parseInt(raw.replace(/,/g, ''), 10);
      if (isNaN(target) || raw.length === 4 && target > 1900) { return; } // leave years as-is
      var useComma = raw.indexOf(',') > -1;
      $({ n: 0 }).animate({ n: target }, {
        duration: 1400,
        easing: 'swing',
        step: function (now) {
          var v = Math.round(now);
          $el.text(useComma ? v.toLocaleString('en-US') : v);
        },
        complete: function () { $el.text(raw); }
      });
    }

    /* Reveal on scroll + trigger counters */
    var revealTargets = '.section-head, .company-card, .leader, .panel, .news-feature, .news-item, .office, .enquiry-form, .careers-band, .hq-list li';
    if ('IntersectionObserver' in window && !reduceMotion) {
      $(revealTargets).addClass('reveal');
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { rootMargin: '0px 0px -8% 0px' });
      $('.reveal').each(function () { io.observe(this); });

      var factsIo = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            $(entry.target).find('.js-count').each(function () { countUp($(this)); });
            factsIo.unobserve(entry.target);
          }
        });
      }, { threshold: .4 });
      $('.facts').each(function () { factsIo.observe(this); });
    }

    /* Enquiry form — client validation + AJAX submit to contact-submit.php */
    var $form = $('#enquiryForm');
    var $btn = $('#formSubmit');
    var $ok = $('#formSuccess');
    var $err = $('#formError');

    $form.find('input, select, textarea').on('blur change', function () {
      if ($form.hasClass('was-validated')) { return; }
      if (this.value !== '' || this.required) {
        $(this).toggleClass('is-invalid', !this.checkValidity());
      }
    });

    $form.on('submit', function (e) {
      e.preventDefault();
      $ok.addClass('d-none');
      $err.addClass('d-none');
      $form.find('.is-invalid').removeClass('is-invalid');

      if (!this.checkValidity()) {
        $form.addClass('was-validated');
        $form.find(':invalid').first().trigger('focus');
        return;
      }

      $btn.prop('disabled', true).find('.spinner-border').removeClass('d-none');

      $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      }).done(function (res) {
        if (res.ok) {
          $form[0].reset();
          $form.removeClass('was-validated');
          $ok.text(res.message).removeClass('d-none');
        } else {
          $err.text(res.message).removeClass('d-none');
        }
      }).fail(function (xhr) {
        var res = xhr.responseJSON || {};
        $err.text(res.message || 'We couldn\'t send your enquiry. Please try again.').removeClass('d-none');
        if (res.errors) {
          $.each(res.errors, function (field, msg) {
            var $f = $form.find('[name="' + field + '"]');
            $f.addClass('is-invalid').siblings('.invalid-feedback').text(msg);
          });
        }
      }).always(function () {
        $btn.prop('disabled', false).find('.spinner-border').addClass('d-none');
        var $msg = $ok.hasClass('d-none') ? $err : $ok;
        $('html, body').animate({ scrollTop: $msg.offset().top - 140 }, reduceMotion ? 0 : 300);
      });
    });

    /* Back to top */
    $('.js-scroll-top').on('click', function (e) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: 0 }, reduceMotion ? 0 : 500);
    });
  });
})(jQuery);
