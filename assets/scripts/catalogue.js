$(function () {
  const $filters = $("#filters");
  let request = null;
  let timer = null;

  // restore the search from the address bar
  const saved = new URLSearchParams(location.search);
  $filters.find("[name]").each(function () {
    if (saved.has(this.name)) this.value = saved.get(this.name);
  });

  // .text() and attributes only, so book data is never read as HTML
  function card(book, back) {
    const cover = book.cover
      ? $("<img>", { src: "assets/covers/" + encodeURIComponent(book.cover), alt: "" })
      : $("<div>", { class: "no-cover", text: "No cover" });
    const available = Number(book.available_count) > 0;
    const $text = $("<div>", { class: "card-text" }).append(
      $("<strong>", { text: book.title }),
      $("<span>", { text: book.author }),
      $("<span>", { class: "muted", text: book.category }),
      $("<span>", {
        class: "status " + (available ? "success" : "error"),
        text: available ? "Available" : "Unavailable"
      })
    );
    const href = "book.php?" + $.param({ id: book.id, back: back });
    return $("<li>", { class: "card" }).append($("<a>", { href: href }).append(cover, $text));
  }

  function paginate(current, pages) {
    const $nav = $("#pagination").empty();
    if (pages < 2) return;
    for (let i = 1; i <= pages; i++) {
      $("<button>", { type: "button", text: i, "aria-current": i === current ? "page" : null })
        .on("click", () => load(i))
        .appendTo($nav);
    }
  }

  function load(page) {
    clearTimeout(timer);
    if (request) request.abort();
    request = $.getJSON("ajax/search_books.php", $filters.serialize() + "&page=" + page)
      .done(function (data) {
        const back = $filters.serialize() + "&page=" + data.page;
        history.replaceState(null, "", "catalogue.php?" + back);
        $("#results").empty().append(data.books.map((book) => card(book, back)));
        $("#count").attr("class", "muted").text(
          data.total ? data.total + (data.total === 1 ? " book" : " books") + " found"
            : "No books match. Try another search or clear a filter."
        );
        paginate(data.page, data.pages);
      })
      .fail(function (xhr, status) {
        if (status !== "abort") $("#count").attr("class", "error").text("Books could not be loaded. Try again.");
      });
  }

  // wait until the user pauses typing
  $filters.on("input", function () {
    clearTimeout(timer);
    timer = setTimeout(() => load(1), 300);
  });
  $filters.on("submit", (event) => event.preventDefault());

  load(Number(saved.get("page")) || 1);
});
