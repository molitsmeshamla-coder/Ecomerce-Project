<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    nav {
    /*background: #fff;*/
    padding: 10px 20px;
    color:white;
}

.menu {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    gap: 30px;
}

.menu > li {
    position: relative;
    padding: 10px 0;
    cursor: pointer;
}

/* Underline effect */
.menu > li::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
   background: white;
    transition: 0.3s;
}

.menu > li:hover::after {
    width: 100%;
}

/* Submenu hidden */
.submenu {
  color:#000;
    list-style: none;
    position: absolute;
    top: 40px;
    left: 0;
    background: white;
    padding: 10px 0;
    min-width: 150px;
    border-radius: 4px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    display: none;
    z-index: 100;
}

/* Show submenu on hover */
.dropdown:hover .submenu {
    display: block;
}

.submenu li {
    padding: 10px 15px;
    white-space: nowrap;
}

.submenu li:hover {
    background: #f5f5f5;
}
.submenu1 {
    list-style: none;
    color:#000;
}
ul li {
    margin: 2px 0;     /* reduces vertical gap */
    padding: 2px 0;    /* optional: reduces inner spacing */
}
.submenu li {
    margin: 2px 0;
    padding: 5px 5px; /* adjust as you like */
}
.submenu li {
    padding: 3px 5px;
    margin: 0;
}
.submenu li {
    padding: 3px 5px;
    margin: 0;
}
.submenu1 li {
    padding: 3px 5px;
    margin: 0;
}


  </style>
</head>
<body>
 <nav>
    <ul class="menu">
        <li class="dropdown">
            Candles
            <ul class="submenu">
                <table>
                    <tr>
                        <td>
                <li style="color:blueviolet;">Bouquets</li>
                <ul class="submenu1">
                  <li>Cascade bouquet</li>
                  <li>Basket bouquet</li>
                  <li>Composite bouquet</li>
                  <li>Hand-tied bouquet</li>
                </ul>
                        </td>
                        <td>
                <li style="color:blueviolet;">Red Flowers</li>
                 <ul class="submenu1">
                  <li>Zinnia</li>
                  <li>Begonia</li>
                  <li>Cockscomb</li>
                  <li>Camellia</li>
                </ul>
                        </td>
                        <td>
                <li style="color:blueviolet;">White Flowers</li>
                <ul class="submenu1">
                  <li>Jasmine</li>
                  <li>Petunia</li>
                  <li>Vinca</li>
                  <li>Daffodil</li>
                </ul>
                        </td>
                    </tr>
                </table>
            </ul>
        </li>

        <li >
            Candlestick
            
        </li>

        <li >
            Beeswax
            
        </li>

        <li class="dropdown">
            Jewel Candles
            <ul class="submenu">
                <li>Anemone</li>
                <li>Sunflowers</li>
                <li>Lilies</li>
                 <li>Roses</li>
                  <li>Gerbera</li>
            </ul>
        </li>
        <li>
            Lanterns
        </li>
         <li class="dropdown">
            More
             <ul class="submenu">
                <li>Scented Candle</li>
                <li>Featured</li>
                <li>Blogs</li>
            </ul>
        </li>
    </ul>
</nav>
 

</body>
</html>

