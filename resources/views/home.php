<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <?php 
  // echo '<pre>', print_r($data, true), '</pre>'; 
  ?>

  <table>
    <thead>
      <tr>
        <th>Название</th>
        <th>Изображение</th>
        <th>Описание</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $item): ?>
        <tr>
          <td class="entity-name">
            <?php echo $item->name; ?>
          </td>
          <td>
            <?php 
              $avatar = $item->getAvatarPathAttribute();
              if($avatar){
            ?>
              <img src="<?php echo $avatar; ?>" alt="" style="width: 50px;     height: 50px;">
            <?php } else { ?>
              -
            <?php } ?>
          </td>
          <td>
            <?php echo ($item->description ? $item->description : "-"); ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>

</html>