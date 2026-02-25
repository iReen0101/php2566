<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.js"></script>
    <title>Document</title>
    <style>
        body {
            width: 90%;
            margin:  auto;
        }

        .chart-container {
            width: 100%;
            height: auto;
        }
    </style>
    
</head>
<body>
    <div id="chart-container" >
      <canvas id="graphCanvas" style="height: 370px; width: 80%;"></canvas>
    </div>

    <script>
    $(document).ready(function(){
        showGraph();
    });

    function showGraph() {
    {
        $.post('data.php', function(data) {
            console.log(data);
            var id = [];
            var grade = [];

        for(var i in data) {
            id.push(data[i].id + " " + data[i].fname);
            grade.push(data[i].grade);
        }

        var chartdata = {
            labels: id,
            datasets : [{
                label: 'grade',
                backgroundColor: 'orange',
                borderColor: 'orange',
                hoverBackgroundColor: 'red',
                hoverBorderColor: 'orange',
                data: grade
            }]
        };

        var graphTarget = $("#graphCanvas");
        
        var barGraph = new Chart(graphTarget, {
            type: 'bar',
            data: chartdata,
            options: {
                legend: {display: false},
                plugins: {
                    title: {
                    display: true,
                    text: 'Bar Chart'
                    }
                }
            }
        })
        })
    }
}
    </script>
</body>
</html>