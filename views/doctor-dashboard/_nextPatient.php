<div class="card border-0 shadow-lg rounded-4">

<div class="card-body text-center">

<h5 class="mb-4">

Next Patient

</h5>

<?php if($nextPatient): ?>

<h1 class="display-2 text-primary fw-bold">

<?= $nextPatient->token_number ?>

</h1>

<h3>

<?= $nextPatient->patient->name ?>

</h3>

<p>

Waiting for consultation

</p>

<a href="<?= \yii\helpers\Url::to(['call-next','id'=>$nextPatient->id]) ?>"

class="btn btn-success btn-lg">

<i class="bi bi-megaphone-fill"></i>

Call Patient

</a>

<?php else: ?>

<div class="alert alert-success">

No waiting patients

</div>

<?php endif; ?>

</div>

</div>