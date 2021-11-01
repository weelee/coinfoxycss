(function () {

  var toggles;

  function selectElements () {
    toggles = document.querySelectorAll ('[data-toggle="classname"]');
  }

  function doToggleClassName (element, reset = false) {
    var selectorTarget = element.getAttribute ('data-target');
    if (selectorTarget) {
      var targets = document.querySelectorAll (selectorTarget);
      if (targets && targets.length > 0) {
        var classname = element.getAttribute ('data-classname');
        if (!classname) { classname = "open"; }
        targets.forEach (
          function (target) {
            if (!reset) {
              target.classList.toggle (classname);
              element.classList.toggle (classname);
            }
            else {
              target.classList.remove (classname);
              element.classList.remove (classname);
            }
          }
        );
      }
    }
  }

  function onClickElement (e) {
    doToggleClassName (e.currentTarget);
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

  function resetElements () {
    toggles.forEach (
      function (toggle) {
        if (!toggle.getAttribute ('aria-ignorewindowresize')) {
          doToggleClassName (toggle, true);
        }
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

  window.addEventListener (
    "resize",
    resetElements
  );

})();
