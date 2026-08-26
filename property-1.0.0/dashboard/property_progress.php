<?php
$steps=[
  ['addproperty.php','Basic'],
  ['propertyspecifications.php','Specifications'],
  ['propertyimages.php','Images'],
  ['propertyamenities.php','Amenities'],
  ['propertyprices.php','Prices']
];
$current_step=$current_step??1;
?>
<div class="property-wizard mb-4">
    <div class="wizard-steps">
        <?php foreach($steps as $i=>$step): $n=$i+1; $active=$n===$current_step; $done=$n<$current_step; ?>
        <a class="wizard-step <?=($active?'active ':'').($done?'done':'')?>"
            href="<?=$n===1?$step[0]:$step[0].'?property_id='.(int)$property_id?>">
            <span class="wizard-number"><?=$done?'✓':$n?></span><span><?=$step[1]?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>