$(document).ready(function () {
  $("input, select, textarea").focus(function () {
    $(this).css("border-color", "#1e40af");
  }).blur(function () {
    $(this).css("border-color", "#bbb");
  });
});
