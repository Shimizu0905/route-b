console.log("--- Policy Check Script Loaded ---");

jQuery(document).ready(function ($) {
  console.log("--- jQuery Ready ---");

  // MW WP Formのレンダリングを待つため少し長めに待機
  setTimeout(function () {
    // agreementに関連する全てのインプットを網羅的に探す
    var $target = $('input[name^="agreement"]');
    var $links = $(".policy-list a");
    var $wrapper = $(".agreement-checkbox-wrapper");
    var clickedUrls = new Set();

    console.log("Target count (refined):", $target.length);
    console.log("Link count:", $links.length);

    if ($target.length > 0) {
      // 初期ロック
      $wrapper.css({
        "pointer-events": "none",
        opacity: "0.5",
      });
      console.log("Initial Lock Applied");

      $links.on("click", function () {
        var url = $(this).attr("href");
        clickedUrls.add(url);
        console.log("Clicked:", url, " | Total:", clickedUrls.size);

        if (clickedUrls.size >= 2) {
          // ロック解除
          $wrapper.css({
            "pointer-events": "auto",
            opacity: "1",
          });
          console.log("Unlock Success!");
          $(".policy-note").css("color", "#28a745");
        }
      });
    } else {
      console.log(
        "Error: Checkbox still not found. Check the name attribute in MW WP Form.",
      );
    }
  }, 1000); // 1秒待機
});
