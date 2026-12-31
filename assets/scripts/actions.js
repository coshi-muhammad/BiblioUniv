$(function () {
  $("[data-action]").on("click", function () {
    const $button = $(this);
    const action = $button.data("action");
    if (!confirm($button.data("confirm"))) return;
    $button.prop("disabled", true);

    $.post("ajax/loans.php", { action: action, id: $button.data("id") }, null, "json")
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
