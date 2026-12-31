$(function () {
  $("#review-form").on("submit", function (event) {
    event.preventDefault();
    $.post("ajax/review.php", $(this).serialize(), null, "json")
      .done(() => location.reload())
      .fail(function (xhr) {
        $("#review-status").attr("class", "error").text(xhr.responseJSON?.message || "Review not saved. Try again.");
      });
  });
});
