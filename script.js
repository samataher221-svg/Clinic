(function ($) {
  'use strict';

  $(document).ready(function () {

    // ================== TODO LIST ==================
    var todoListItem = $('.todo-list');
    var todoListInput = $('.todo-list-input');

    $('.todo-list-add-btn').on("click", function (event) {
      event.preventDefault();

      var item = $(this).prevAll('.todo-list-input').val();

      if (item) {
        todoListItem.append(
          "<li><div class='form-check'><label class='form-check-label'>" +
          "<input class='checkbox' type='checkbox'/>" + item +
          "<i class='input-helper'></i></label></div>" +
          "<i class='remove mdi mdi-close-circle-outline'></i></li>"
        );
        todoListInput.val("");
      }
    });

    todoListItem.on('change', '.checkbox', function () {
      $(this).closest("li").toggleClass('completed');
    });

    todoListItem.on('click', '.remove', function () {
      $(this).parent().remove();
    });

    // ================== SEARCH ==================
    let btn = document.getElementById("searchBtn");
    let input = document.getElementById("searchInput");

    function handleSearch() {

      let value = input.value.trim();

      if (value === "") {
        alert("اكتب اسم المريض");
        input.focus();
        return;
      }

      // 🔥 تحويل لصفحة التفاصيل (اسم فقط)
      window.location.href =
        `patient-details.php?query=${encodeURIComponent(value)}`;
    }

    // زرار
    if (btn) {
      btn.addEventListener("click", handleSearch);
    }

    // Enter
    if (input) {
      input.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
          e.preventDefault();
          handleSearch();
        }
      });
    }

  });

})(jQuery);