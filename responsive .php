<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .demo-view {
    width: 100%;
    margin: 0 auto;
    transition: width 0.4s ease;
}

.demo-laptop {
    width: 100%;   /* Full width */
}

.demo-tablet {
    width: 768px;  /* Tablet viewport */
}

.demo-phone {
    width: 375px;  /* Phone viewport */
}
.bi{color: white;font-size: 22;}

    </style>
</head>
<body>
  <script>
document.querySelectorAll(".view-btn").forEach(function(btn){
    btn.addEventListener("click", function(){

        let view = this.getAttribute("data-view");
        let box = document.getElementById("demoContainer");

        box.className = "demo-view"; // reset

        if(view === "laptop"){
            box.classList.add("demo-laptop");
        } 
        else if(view === "tablet"){
            box.classList.add("demo-tablet");
        } 
        else if(view === "phone"){
            box.classList.add("demo-phone");
        }
    });
});
</script>
<div class="top-bar-expand-lg d-flex justify-content-between align-items-center bg-dark p-2">
     
    <h6 class="m-0 text-white">Macand Candles Store OpenCart Responsive Template</h4>

    <div class="responsive-icons d-flex gap-3">
        <i class="bi bi-phone text-white"></i>
        <i class="bi bi-tablet text-white"></i>
        <i class="bi bi-laptop text-white"></i>
        <i class="bi bi-display"></i>
    </div>
  

    <div>
        <button class="btn btn-success btn-sm" style="color:black;">Add to Cart</button>
        <button class="btn btn-light btn-sm">Get Unlimited Downloads</button>
    </div>
</div>

<!-- PAGE CONTENT -->
<div id="demoContainer" class="demo-view my-3">
   <?php include "index.php";?>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>

