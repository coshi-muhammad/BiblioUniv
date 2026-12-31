$(function () {
  $("#new, #confirm").on("input", function () {
    const confirmation = document.getElementById("confirm");
    confirmation.setCustomValidity(confirmation.value === $("#new").val() ? "" : "Passwords do not match.");
  });

  $("#cover").on("change", function () {
    const file = this.files[0];
    this.setCustomValidity(file && file.size > 2 * 1024 * 1024 ? "The cover must be 2 MB or smaller." : "");
    this.reportValidity();
  });

  $("[data-action]").on("click", function () {
    const $button = $(this);
    const action = $button.data("action");
    if (!confirm($button.data("confirm"))) return;
    $button.prop("disabled", true);

    $.post($button.data("url") || "ajax/loans.php", { action: action, id: $button.data("id") }, null, "json")
      .done(function (res) {
        $("#message").attr("class", "success").text(res.message);
        if (action !== "reserve") setTimeout(() => location.reload(), 800);
      })
      .fail(function (xhr) {
        $("#message").attr("class", "error").text(xhr.responseJSON?.message || "Something went wrong. Try again.");
        $button.prop("disabled", false);
      });
  });
});
