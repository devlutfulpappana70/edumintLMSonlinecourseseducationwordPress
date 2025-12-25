; (function ($) {
    "use strict";

    $(document).ready(function () {

        // 02. Mobile Menu Js
        $("#edumint_main_menu").meanmenu({
            meanMenuContainer: ".mobile-menu",
            meanScreenWidth: "1199",
            meanExpand: ['<i class="fa fa-plus"></i>'],
        });

        ////////////////////////////////////////////////////
        // 03. Sidebar Js
        $(".side-toggle-btn").on("click", function () {
            $(".offcanvas__area").toggleClass("offcanvas-opened");
            $(".body-overlay").toggleClass("opened");
            $("body").toggleClass("locked");
        });

        ////////////////////////////////////////////////////
        // 03. Sidebar Js
        $(".offcanvas__close-btn").on("click", function () {
            $(".offcanvas__area").removeClass("offcanvas-opened");
            $(".body-overlay").removeClass("opened");
            $("body").removeClass("locked");
        });

        ////////////////////////////////////////////////////
        // 04. Body overlay Js
        $(".body-overlay").on("click", function () {
            $(".offcanvas__area").removeClass("offcanvas-opened");
            $(".body-overlay").removeClass("opened");
            $("body").removeClass("locked");
        });

        /*--------------------------------------------
            Search Popup
        ---------------------------------------------*/
        var bodyOvrelay = $('#body-overlay');
        var searchPopup = $('#td-search-popup');

        $(document).on('click', '#body-overlay', function (e) {
            e.preventDefault();
            bodyOvrelay.removeClass('active');
            searchPopup.removeClass('active');
        });
        $(document).on('click', '.search-bar', function (e) {
            e.preventDefault();
            searchPopup.addClass('active');
            bodyOvrelay.addClass('active');
        });

        /*----------------------------------------
           back to top
        ----------------------------------------*/
        $(document).on('click', '.back-to-top', function () {
            $("html,body").animate({
                scrollTop: 0
            }, 2000);
        });

    });

    $(window).on("scroll", function () {
        /*---------------------------------------
            back-to-top
        -----------------------------------------*/
        var ScrollTop = $('.back-to-top');
        if ($(window).scrollTop() > 1000) {
            ScrollTop.fadeIn(1000);
        } else {
            ScrollTop.fadeOut(1000);
        }

        /*---------------------------------------
            sticky-active
        -----------------------------------------*/
        var scroll = $(window).scrollTop();
        if (scroll < 445) {
            $(".navbar").removeClass("sticky-active");
        } else {
            $(".navbar").addClass("sticky-active");
        }

    });


    $(window).on('load', function () {

        /*-----------------
            preloader
        ------------------*/
        var preLoder = $("#preloader");
        preLoder.fadeOut(0);

        /*-----------------
            back to top
        ------------------*/
        var backtoTop = $('.back-to-top')
        backtoTop.fadeOut();

        /*---------------------
            Cancel Preloader
        ----------------------*/
        $(document).on('click', '.cancel-preloader a', function (e) {
            e.preventDefault();
            $("#preloader").fadeOut(2000);
        });

        // $('#filter-form input').on('change', function () {
        //     // Submit the form when any input field changes.
        //     $('#filter-form').submit();
        // });

        // JavaScript code for handling form submission
        $('#filter-form input[type="checkbox"]').on('change', function () {
            // Create an array to store the selected categories
            var selectedCategories = [];
            $('#filter-form input[name="cat[]"]:checked').each(function () {
                selectedCategories.push($(this).val());
            });

            // Create an array to store the selected course types
            var selectedCourseTypes = [];
            $('#filter-form input[name="course-type[]"]:checked').each(function () {
                selectedCourseTypes.push($(this).val());
            });

            // Create an array to store the selected course levels
            var selectedCourseLevels = [];
            $('#filter-form input[name="course-level[]"]:checked').each(function () {
                selectedCourseLevels.push($(this).val());
            });

            // Update the hidden input fields with the selected values
            $('#filter-form input[name="cat"]').val(selectedCategories.join(','));
            $('#filter-form input[name="course-type"]').val(selectedCourseTypes.join(','));
            $('#filter-form input[name="course-level"]').val(selectedCourseLevels.join(','));

            // Submit the form
            $('#filter-form').submit();
        });

    });



})(jQuery);