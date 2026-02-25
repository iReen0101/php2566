<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OpenWeatherMap API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .display{
            margin: 10px;
            padding: 10px;
            width: auto;
            height: 100px;   
        }
    </style>
</head>
<body class="bg-light">   
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mt-5">
                <h1>Openweather map</h1>
                <form id="locationForm">
                    <div class="input-group mb-3 mt-5">
                        <input type="text" class="form-control" id="location" placeholder="ชื่อเมือง">
                        <button class="btn btn-outline-secondary" type="submit" >ค้นหา</button>
                    </div>
                </form>
            </div>

            <!-- show data -->
            <div class="col-12">
                <div class="card text-center mx-auto mt-5 bg-secondary" style="width: 50rem; ">
                    <div class="card-body text-light">
                        <h1 id="name"></h1>
                        <h3 id="temp"></h3>
                        <img id="icon" src="">
                        <h3 id="desc"></h3>   
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function(){
            $('#locationForm').submit(function(){
                var location = $('#location').val()
                event.preventDefault();
                $.ajax({
                    method:"GET",
                    url:"https://api.openweathermap.org/data/2.5/weather?q="+ location + "&lang=th&appid=80d2a0d7c643385e620b1b8400c46464&units=metric"
                }).done(function(data){
                    $('#name').empty(); 
                    $('#temp').empty(); 
                    $('#icon').empty(); 
                    $('#desc').empty(); 
                    $('#name').append(data.name); 
                    $('#temp').append(data.main.temp+' C'); 
                    $('#icon').attr("src", "http://openweathermap.org/img/w/"+ data.weather[0].icon+'.png'); 
                    $('#desc').append(data.weather[0].description); 
                });
                
            });
        });
    </script>

</body>
</html>