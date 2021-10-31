(function () {

  var toggles;

  function selectElements () {
    toggles = document.querySelectorAll ('[data-toggle="classname"]');
  }

  function onClickElement (e) {
    var element = e.currentTarget;
    var selectorTarget = element.getAttribute ('data-target');
    if (selectorTarget) {
      var targets = document.querySelectorAll (selectorTarget);
      if (targets && targets.length > 0) {
        var classname = element.getAttribute ('data-classname');
        if (!classname) { classname = "open"; }
        targets.forEach (
          function (target) {
            target.classList.toggle (classname);
            element.classList.toggle (classname);
          }
        );
      }
    }
  }

  function processElements () {
    toggles.forEach (
      function (toggle) {
        toggle.addEventListener (
          "click",
          onClickElement
        );
      }
    );
  }

  document.addEventListener (
    "DOMContentLoaded",
    function (e) {
      selectElements ();
      processElements ();
    }
  );

})();
