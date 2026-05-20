

$(document).ready(function () {
  if ($(".authors-slider").length != 0) {
    $(".authors-slider").addClass("owl-carousel owl-theme");
    $(".authors-slider").owlCarousel({
      loop: false,
      nav: true,
      navText: [
        '<i class="fas fa-angle-left"></i>',
        '<i class="fas fa-angle-right"></i>',
      ],
      dots: false,
      margin: 0,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      mouseDrag: true,
      margin: 20,
      responsiveClass: true,
      responsive: {
        0: {
          items: 1,
        },
        576: {
          items: 1,
        },
        768: {
          items: 1,
        },
        1200: {
          items: 1,
        },
      },
    });
  }

  if ($(window).width() < 991) {
    if ($(".clients-reviews-slider").length != 0) {
      $(".clients-reviews-slider").addClass("owl-carousel owl-theme");
      $(".clients-reviews-slider").owlCarousel({
        loop: false,
        nav: false,
        navText: [
          '<i class="fas fa-angle-left"></i>',
          '<i class="fas fa-angle-right"></i>',
        ],
        dots: true,
        margin: 25,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive: {
          0: {
            items: 1,
          },

          575: {
            items: 1,
          },
          768: {
            items: 2,
          },
        },
      });
    }
  }

  if ($(window).width() < 991) {
    if ($(".our-wrt-serv-col").length != 0) {
      $(".our-wrt-serv-col").addClass("owl-carousel owl-theme");
      $(".our-wrt-serv-col").owlCarousel({
        loop: false,
        nav: false,
        margin: 0,
        dots: true,
        autoplay: false,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        mouseDrag: true,
        responsiveClass: true,
        responsive: {
          0: {
            items: 1,
          },
          576: {
            items: 2,
          },
          768: {
            items: 2,
          },
        },
      });
    }
  }

  if ($(window).width() < 991) {
    if ($(".compr-serv-boxes-slider").length != 0) {
      $(".compr-serv-boxes-slider").addClass("owl-carousel owl-theme");
      $(".compr-serv-boxes-slider").owlCarousel({
        loop: false,
        nav: false,
        margin: 5,
        dots: true,
        autoplay: false,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        mouseDrag: true,
        autoHeight: true,
        responsiveClass: true,
        responsive: {
          0: {
            items: 2,
          },
          576: {
            items: 2,
          },
          768: {
            items: 2,
          },
        },
      });
    }
  }

  if ($(window).width() < 991) {
    if ($(".authors-sec-slider").length != 0) {
      $(".authors-sec-slider").addClass("owl-carousel owl-theme");
      $(".authors-sec-slider").owlCarousel({
        loop: false,
        nav: false,
        margin: 0,
        dots: true,
        autoplay: false,
        autoplayTimeout: 4000,
        autoplayHoverPause: true,
        mouseDrag: true,
        responsiveClass: true,
        responsive: {
          0: {
            items: 1,
          },
          768: {
            items: 2,
          },
        },
      });
    }
  }

  if ($(".procedure-slider").length != 0) {
    $(".procedure-slider").addClass("owl-carousel owl-theme");
    $(".procedure-slider").owlCarousel({
      loop: false,
      nav: false,
      margin: 0,
      dots: true,
      autoplay: false,
      autoplayTimeout: 4000,
      autoplayHoverPause: true,
      mouseDrag: true,
      responsiveClass: true,
      responsive: {
        0: {
          items: 1,
        },
        768: {
          items: 1,
        },
      },
    });
  }
  // sticky header
  $(window).scroll(function () {
    var scroll = $(window).scrollTop();
    if (scroll > 105) {
      $("header").addClass("sticky-header");
    } else {
      $("header").removeClass("sticky-header");
    }
  });

  $(".flip-2").on("done", function () {});
  $(".flip-2").on("beforeFlipping", function (e, data) {});
  $(".flip-2").on("afterFlipping", function (e, data) {});

  $(".lazy").Lazy({
    // your configuration goes here
    scrollDirection: "vertical",
    effect: "fadeIn",
    visibleOnly: true,
    onError: function (element) {
      console.log("error loading " + element.data("src"));
    },
  });

  /* popup js */
  $("#entry-box_close").click(function () {
    $("#entry-popup").fadeOut();
  });
  $(".open-popup").click(function () {
    $("#entry-popup").css("display", "flex").fadeIn();
  });

  /* popup js */

  // header hover dropdown
  if ($(window).width() > 991) {
    $("li.dropdown").hover(
      function () {
        $(this).find(".dropdown-menu").stop(true, true).delay(200).fadeIn(500);
      },
      function () {
        $(this).find(".dropdown-menu").stop(true, true).delay(200).fadeOut(500);
      }
    );
  }

  $(".cust-navbar .navbar-toggler").click(function () {
    $("body").toggleClass("removeScroll");
  });
}); // Document Ready Function CLOSE HERE

// Services Rates
//Ghostwritin Tab
$("#projtype").change(function () {
  console.log($(this).find(":selected").text());
});
$("#projfeat").change(function () {
  console.log($(this).find(":selected").text());
});

var standar_price = $(".standar_price").text();
var premier_price = $(".premier_price").text();

$("#projfeat").change(function () {
  var targetfeatures = $("#projfeat").find(":selected").val();
  if (targetfeatures == "standard") {
    console.log(standar_price);
    window.localStorage.setItem("wordCount", standar_price);
  } else {
    console.log(premier_price);
    window.localStorage.setItem("wordCount", premier_price);
  }
});



//Editorial Tab
var copyseniorpric = $(".copyseniorpric").text();
var copypremimpric = $(".copypremimpric").text();
var lineseniorpric = $(".lineseniorpric").text();
var linepremimpric = $(".linepremimpric").text();
var hevseniorpric = $(".hevseniorpric").text();
var hevpremimpric = $(".hevpremimpric").text();

$("#editor_serv").change(function () {
  var editorialfeatures = $(this).find(":selected").val();
  // var wrds_count = $('.wrds_count').val();
  // var totolwdprice = editorialfeatures * wrds_count;

  if (editorialfeatures == "ce") {
    $("#editor_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        copyseniorpric +
        ">Senior</option> <option value=" +
        copypremimpric +
        ">Premium</option>"
    );
  } else if (editorialfeatures == "led") {
    $("#editor_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        lineseniorpric +
        ">Senior</option> <option value=" +
        linepremimpric +
        ">Premium</option>"
    );
  } else {
    $("#editor_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        hevseniorpric +
        ">Senior</option> <option value=" +
        hevpremimpric +
        ">Premium</option>"
    );
  }
});

$(".wrds_count, #editor_serv_pack").change(function () {
  var editorialpakcs = $("#editor_serv_pack").find(":selected").val();
  var wrds_count = $(".wrds_count").val();
  var totolwdprice = editorialpakcs * wrds_count;
  window.localStorage.setItem("wordCount", totolwdprice);
  // console.log(wrds_count);
  // console.log(editorialpakcs);
  console.log(totolwdprice);
});

//Children Book Ghoswriting Tab
var cbpstandpric = $(".cbpstandpric").text();
var cbppremimpric = $(".cbppremimpric").text();
var erstandpric = $(".erstandpric").text();
var erpremimpric = $(".erpremimpric").text();
var fcbstandpric = $(".fcbstandpric").text();
var fcbpremimpric = $(".fcbpremimpric").text();
var mgstandpric = $(".mgstandpric").text();
var mgpremimpric = $(".mgpremimpric").text();
var yastandpric = $(".yastandpric").text();
var yapremimpric = $(".yapremimpric").text();
$("#c_book_serv").change(function () {
  var cbookfeatures = $(this).find(":selected").val();
  if (cbookfeatures == "cpb") {
    $("#c_book_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        cbpstandpric +
        ">Standard</option> <option value=" +
        cbppremimpric +
        ">Premium</option>"
    );
  } else if (cbookfeatures == "er") {
    $("#c_book_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        erstandpric +
        ">Standard</option> <option value=" +
        erpremimpric +
        ">Premium</option>"
    );
  } else if (cbookfeatures == "fcb") {
    $("#c_book_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        fcbstandpric +
        ">Standard</option> <option value=" +
        fcbpremimpric +
        ">Premium</option>"
    );
  } else if (cbookfeatures == "mg") {
    $("#c_book_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        mgstandpric +
        ">Standard</option> <option value=" +
        mgpremimpric +
        ">Premium</option>"
    );
  } else {
    $("#c_book_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        yastandpric +
        ">Standard</option> <option value=" +
        yapremimpric +
        ">Premium</option>"
    );
  }
});

$(".wrds_count_cbook, #c_book_serv_pack").change(function () {
  var cbookpakcs = $("#c_book_serv_pack").find(":selected").val();
  var wrds_count_cbook = $(".wrds_count_cbook").val();
  var totolwdprice_cbook = cbookpakcs * wrds_count_cbook;
  window.localStorage.setItem("wordCount", totolwdprice_cbook);
  // console.log(wrds_count);
  // console.log(editorialpakcs);
  console.log(totolwdprice_cbook);
});

//Children Book Editing Tab

var cbpedstandpric = $(".cbpedstandpric").text();
var cbpedpremimpric = $(".cbpedpremimpric").text();
var fcbedstandpric = $(".fcbedstandpric").text();
var fcbedpremimpric = $(".fcbedpremimpric").text();
var mgsedtandpric = $(".mgsedtandpric").text();
var mgedpremimpric = $(".mgedpremimpric").text();
var yaedstandpric = $(".yaedstandpric").text();
var yaedpremimpric = $(".yaedpremimpric").text();
$("#c_bookedit_serv").change(function () {
  var cbookfeatures = $(this).find(":selected").val();
  if (cbookfeatures == "cpbed") {
    $("#c_bokedit_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        cbpedstandpric +
        ">Standard</option> <option value=" +
        cbpedpremimpric +
        ">Premium</option>"
    );
  } else if (cbookfeatures == "fcbed") {
    $("#c_bokedit_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        fcbedstandpric +
        ">Standard</option> <option value=" +
        fcbedpremimpric +
        ">Premium</option>"
    );
  } else if (cbookfeatures == "mged") {
    $("#c_bokedit_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        mgsedtandpric +
        ">Standard</option> <option value=" +
        mgedpremimpric +
        ">Premium</option>"
    );
  } else {
    $("#c_bokedit_serv_pack").html(
      "<option value='default' disabled selected>Select Package</option> <option value=" +
        yaedstandpric +
        ">Standard</option> <option value=" +
        yaedpremimpric +
        ">Premium</option>"
    );
  }
});

$(".wrds_cnt_cbookedit, #c_bokedit_serv_pack").change(function () {
  var cbookeditpakcs = $("#c_bokedit_serv_pack").find(":selected").val();
  var wrds_cnt_cbookedit = $(".wrds_cnt_cbookedit").val();
  var totalcbeditprice_cbook = cbookeditpakcs * wrds_cnt_cbookedit;
  window.localStorage.setItem("wordCount", totalcbeditprice_cbook);

 
  console.log(totalcbeditprice_cbook);
});

$(".book-nav ul .nav-item").click("on", function () {
  $(this).addClass("selected");
});
$(".book-nav ul .nav-item:first-child").addClass("selected");

$("#myTabContent .tab-pane").each(function (s) {
  $(".set_tab_" + s + " " + ".well").click(function () {
    $(".set_tab_" + s + " " + ".well").removeClass("well-act");
    $(this).addClass("well-act");
  });
});

$(".common_set_tab .well").on("click", function () {
  var inerselected = $("#tab-0 .common_set_tab").find("well-act");
  if (inerselected) {
    $("li.nav-item.selected").css({
      "pointer-events": "auto",
      opacity: "1",
    });
    $(".book-nav ul .nav-item.selected").next().css({
      "pointer-events": "auto",
      opacity: "1",
    });
    // $('.back-next ul li a.act').css({"pointer-events": "auto", "opacity": "1"});
    bootstrapTabControl();
  } else {
    console.log("value not found");
  }
});


$(".book-nav ul li.nav-item .nav-link").click(function () {
  $(".act").addClass("disablednext");
  $(".act").removeClass("enablednext");
});
$(".common_set_tab .well").click(function () {
  $(".act").addClass("enablednext");
  $(".act").removeClass("disablednext");
});
$(".act").click(function () {
  $(".act").addClass("disablednext");
  $(this).removeClass("enablednext");
});

function bootstrapTabControl() {
  var i,
    items = $(".book-nav .nav-link"),
    pane = $("#myTabContent .tab-pane");
  // next



  $(".act").on("click", function () {
    for (i = 0; i < items.length; i++) {
      if ($(items[i]).hasClass("active") == true) {
        break;
      }
    }
    if (i < items.length - 1) {
      // for tab
      console.log(i);
      console.log(items);
      $(items[i]).removeClass("active");
      $(items[i + 1]).addClass("active");
      // for pane
      $(pane[i]).removeClass("show active");
      $(pane[i + 1]).addClass("show active");
      // console.log(i)
    }
  });

  // Prev
  $(".card-demo").on("click", function () {
    for (i = 0; i < items.length; i++) {
      if ($(items[i]).hasClass("active") == true) {
        break;
      }
    }
    if (i != 0) {
      // for tab
      $(items[i]).removeClass("active");
      $(items[i - 1]).addClass("active");
      // for pane
      $(pane[i]).removeClass("show active");
      $(pane[i - 1]).addClass("show active");
    }
  });
}



$("#myTabContent .tab-pane:last-child .common_set_tab .well").click(
  function () {
    lastTabPan = $("#myTabContent .tab-pane:last-child .common_set_tab").find(
      "well-act"
    );
    if (lastTabPan) {
      //All li elements have class selected
      $(".set_alert").attr("id", "all_step_done_set");
      $("#all_step_done_set").slideToggle("slow");
      // $('#all_step_done_set').css({"height":"auto", "display":"table"});
      $("#all_step_done_set .form_complete a.btn.btn-success").on(
        "click",
        function () {
          $("#leads_setup").css({
            display: "table",
          });
          $(".tabProcess").css({
            display: "none",
          });
        }
      );
    }
  }
);

function popupFunc() {
  setTimeout(function () {
    $("#entry-popup").css("display", "flex").fadeIn();
  }, 30000);
}





// Timer

