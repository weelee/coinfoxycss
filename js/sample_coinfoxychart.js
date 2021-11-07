(function () {

  window.exampleGenerateChartLine = function (id) {
    var ele = document.getElementById (id);
    if (!ele) { return; }
    var ctx = ele.getContext ('2d');
    var config = {
      type: 'line',
      options: { 
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x : {
            display: false,
          },
          y: {
            display: false,
          },
        },
        elements: {
          point:{
            radius: 0,
          }
        },
        plugins: { 
          legend: { 
            display: false, 
          }, 
          tooltip: {
            enabled: false,
          },
        }, 
      },
      data: {
        labels: ['one', 'two', 'three', 'four', 'five', 'six', 'seven'],
        datasets: [
          {
            label: 'bla',
            data: [65, 59, 80, 81, 56, 55, 70],
            fill: false,
            borderColor: '#18DD96',
            tension: .5,
            borderWidth: 1,
          }
        ]
      },
    };

    new Chart (ctx, config);
  }

  window.exampleGenerateChartAreaLg = function (id, colour_start = 'rgba(24, 221, 150, .7)', colour_end = 'rgba(24, 221, 150, 0)') {
    var ele = document.getElementById (id);
    if (!ele) { return; }
    var grcnv = document.createElement ('CANVAS');
    var grctx = grcnv.getContext ('2d');
    var gradient = grctx.createLinearGradient (0, 0, 0, 400);
    gradient.addColorStop(0, colour_start);   
    gradient.addColorStop(1, colour_end);
    var ctx = ele.getContext ('2d');
    var config = {
      type: 'line',
      options: { 
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x : {
            display: false,
          },
          y: {
            ticks: {
              display: false,
            },
            grid: {
              borderWidth: 0,
            },
          },
        },
        elements: {
          point:{
            radius: 0,
          }
        },
        plugins: { 
          legend: { 
            display: false, 
          }, 
          tooltip: {
            enabled: false,
          },
        }, 
      },
      data: {
        labels: ['one', 'two', 'three', 'four', 'five', 'six', 'seven'],
        datasets: [
          {
            fill: true,
            backgroundColor: gradient,
            label: '',
            data: [41, 45, 72, 50, 55, 47, 49],
            borderColor: '#18DD96',
            tension: .5,
          }
        ]
      },
    };

    new Chart (ctx, config);
  }

  window.exampleGenerateChartAreaSm = function (id, border = '#18DD96', colour_start = 'rgba(24, 221, 150, .3)', colour_end = 'rgba(24, 221, 150, 0)') {
    var ele = document.getElementById (id);
    if (!ele) { return; }
    var grcnv = document.createElement ('CANVAS');
    var grctx = grcnv.getContext ('2d');
    var gradient = grctx.createLinearGradient (0, 0, 0, 400);
    gradient.addColorStop(0, colour_start);   
    gradient.addColorStop(1, colour_end);
    var ctx = ele.getContext ('2d');
    var config = {
      type: 'line',
      options: { 
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x : {
            display: false,
          },
          y: {
            display: false,
          },
        },
        elements: {
          point:{
            radius: 0,
          }
        },
        plugins: { 
          legend: { 
            display: false, 
          }, 
          tooltip: {
            enabled: false,
          },
        }, 
      },
      data: {
        labels: ['one', 'two', 'three', 'four', 'five', 'six', 'seven'],
        datasets: [
          {
            fill: true,
            backgroundColor: gradient,
            label: 'bla',
            data: [41, 45, 72, 50, 55, 47, 49],
            borderColor: border,
            tension: .5,
            borderWidth: 2,
          }
        ]
      },
    };

    new Chart (ctx, config);
  }

})();
