<?php
include('config/common.php')
?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <link href="<?=$CSS?>/bootstrap-5.3/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?=$CSS?>/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
        <script src="<?=$CSS?>/bootstrap-5.3/js/bootstrap.bundle.min.js"></script>
        <script src="js/<?=$PLOTLY?>"></script>
        <script src="js/fast-stats.js"></script>
        <script src="js/sfunc.js"></script>
        <script src="js/sprintf.js"></script>
        <script src="js/readers.js"></script>
        <script src="js/d3.v7.min.js"></script>
        <style>
         .resizable {
             resize: both;
             overflow: scroll;
             border: 1px solid black;
             width: 800px;
             height: 400px;
         }
         .nopadding {
             padding: 0;
             margin: 0;
         }
        </style>
        <title>Scatter Plot</title>
    </head>
    <body>
        <div class="container-fluid">
            <div class="row">
                <h2>Scatter Plot</h2>
                Die kleine Schwester von Splon.
                Mehrere Datenreihen als Scatter-Plot. Das Datenformat ist
                "Name\tx-Wert\ty-Wert\n", Im Moment sind noch keine
                statistischen Berechnungen hinterlegt.
            </div>
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-8">
                    <div class="input-group mb-3">
                        <?php inputGroup("input-title", "text", "Titel"); ?>
                        <?php inputGroup("input-subtitle", "text", "Untertitel"); ?>
                    </div>
                    <div class="input-group mb-3">
                        <?php inputGroup("input-xTitle", "text", "x-Achse"); ?>
                        <?php inputGroup("input-yTitle", "text", "y-Achse"); ?>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="input-width">Width</span>
                        <input type="number" id="cWidth" class="form-control" aria-label="" aria-describedby="input-width" value="600">
                        <span class="input-group-text" id="input-width">Height</span>
                        <input type="number" id="cHeight" class="form-control" aria-label="" aria-describedby="input-height" value="300">
                    </div>
                </div><!-- col-md-8 -->
            </div>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Daten</label>
                    <textarea id="tdata" class="form-control" rows="8" cols="60"></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <?php btnTrigger(); ?>
        </div>
        <?php plotlyDiagExport(); ?>
        </div>
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-8">
                <h4>Beispiel-Daten</h4>
                hitzestabil;      6.3;270<br>
                nicht-hitzestabil;6.2;300<br>
                hitzestabil;      6.3;290<br>
                hitzestabil;      6.7;300<br>
                hitzestabil;      6.6;295<br>
                nicht-hitzestabil;6.1;270<br>
                nicht-hitzestabil;6.3;285<br>
            </div>
    </body>
    <script>
     function makeDiag(){
         let sampleData = readKeyPairs(document.getElementById('tdata').value);
         /*
            let title  = document.getElementById( 'title').value;
            let xtitle = document.getElementById('xtitle').value;
            let ytitle = document.getElementById('ytitle').value;
          */
         let plData = [];
         sampleData.forEach(function(item){
             let ss = {
                 x : item.x,
                 y : item.y,
                 name : item.name,
                 type : 'scatter',
                 mode : 'markers',
             };
             plData.push(
                 ss
             );
         });
         let layout = {
             title: {text: document.getElementById('input-title').value, subtitle: {text: document.getElementById('input-subtitle').value}},
             xaxis: {
                 title: {text: document.getElementById('input-xTitle').value},
                 zeroline: false,
             },
             yaxis: {
                 title: {text: document.getElementById('input-yTitle').value},
                 zeroline: false,
             },
         };
         Plotly.newPlot('plotlyDiagram', plData,layout,  {editable: true, responsive: true},);
     }

     <?php resizeHandler(); ?>
    </script>
</html>
