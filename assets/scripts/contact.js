$(function () {
  $("#contact-form").on("submit", function (event) {
    event.preventDefault();
    const form = this;
    const $button = $(form).find("button").prop("disabled", true);

    $.post("ajax/messages.php", $(form).serialize(), null, "json")
      .done(function (res) {
        $("#status").attr("class", "success").text(res.message);
        form.reset();
      })
      .fail(function (xhr) {
        $("#status").attr("class", "error").text(xhr.responseJSON?.message || "Message not sent. Try again.");
      })
      .always(function () {
        $button.prop("disabled", false);
      });
  });
});
