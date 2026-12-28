<!DOCTYPE html>
<html>
    <head>
    <title></title>
    </head>
        <body>
         <fieldset> 
            <legend>pricing</legend>
            <form method="POST" action="<?php echo$_SERVER['PHP_SELF'];?>">
            <label>quantity </label> <input type="text" name="quan" placeholder="type quantity you want"><br>
            <input type="submit" name="price" value="pricing">
              </form>        
         </fieldset>
     </body>
</html>


<?php
/*
function translate($from_lan, $to_lan, $text){
    $json = json_decode(file_get_contents('https://ajax.googleapis.com/ajax/services/language/translate?v=1.0&q=' . urlencode($text) . '&langpair=' . $from_lan . '|' . $to_lan));
    $translated_text = $json->responseData->translatedText;

    return $translated_text;
}*/

if(isset($_POST['price'])){
  if(isset($_POST['quan']) && !empty($_POST['quan']))
            $quan=$_POST['quan'];
    else
            echo"type the quantity <br>";

        
          if (!empty($quan)){
          if(isset($_POST['price'])) {
            if($quan > 0 && $quan < 10){
                $price1=1080;
                $cost=$price1 * $quan;
              echo $cost . " LE<br>" ;
              echo $quan . " TON<br>";
            }
            elseif($quan >= 10 && $quan < 20 ){
                $price1=1080;
                $cost=$price1 * $quan;
              $quan+=1;
              echo $cost . " LE<br>" ;
              echo $quan . " TON<br>";}

            elseif($quan >= 20 && $quan < 30){
                $price1=1080;
                $cost=$price1 * $quan;
                $quan+=2;
              echo $cost ." LE<br>" ;
              echo $quan . " TON<br>";}

            elseif($quan >= 30 && $quan < 40 ){
                $price1=1080;
                $cost=$price1 * $quan;
              $quan+=3;
              
              echo $cost . " LE<br>" ;
              echo $quan . " TON<br>";}



            elseif($quan >= 40 && $quan < 50 ){
                $price1=1080;
                $cost=$price1 * $quan;
                $quan+=4;
              
              echo $cost . " LE<br>" ;
              echo $quan . " TON<br>";}


            else {
                $price1=1080;
                $cost=$price1 * $quan;
                $quan+=5;
              
              echo $cost . " LE<br>" ;
              echo $quan . " TON<br>";
            }
           }

      }
    }
    
      
        ?>