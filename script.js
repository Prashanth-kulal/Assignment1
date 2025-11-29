$(document).ready(function () {
  // Smooth fade-in of the whole page
  $("body").css("display", "none").fadeIn(600);

  // Fade-in cards one by one
  $(".card").each(function (i) {
    $(this).delay(200 * i).fadeIn(600);
  });
});
