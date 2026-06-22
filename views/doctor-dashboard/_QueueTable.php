<?php

use yii\helpers\Html;

?>

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-dark text-white">

Today's Queue

</div>

<div class="card-body p-0">

<table class="table table-hover mb-0">
            <thead>

            <tr>

                <th>#</th>
                <th>Token</th>
                <th>Patient</th>
                <th>Status</th>
                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            <?php if(!empty($queue)): ?>

                <?php foreach($queue as $i=>$item): ?>

                    <tr>

                        <td><?= $i+1 ?></td>

                        <td><?= $item->token_number ?></td>

                        <td>

                            <?= $item->patient ? $item->patient->name : '' ?>

                        </td>

                        <td>

                            <?php if($item->status=='waiting'): ?>

<span class="badge bg-warning rounded-pill px-3">
    Waiting
</span>

<?php elseif($item->status=='called'): ?>

<span class="badge bg-primary rounded-pill px-3">
    Called
</span>

<?php else: ?>

<span class="badge bg-success rounded-pill px-3">
    Served
</span>

<?php endif; ?>

                        </td>

                        <td>

                            <?php if($item->status=='waiting' && $nextPatient && $item->id==$nextPatient->id): ?>

                                <?= Html::a(
                                    'Call Patient',
                                    ['call-next','id'=>$item->id],
                                    [
                                        'class'=>'btn btn-primary btn-sm rounded-pill',
                                        'data-method'=>'post'
                                    ]
                                ) ?>

                            <?php elseif($item->status=='waiting'): ?>

                                <button class="btn btn-secondary btn-sm" disabled>

                                    Waiting...

                                </button>

                            <?php endif; ?>

                            <?php if($item->status=='called'): ?>

                                <?= Html::a(
                                    'Mark Served',
                                    ['serve','id'=>$item->id],
                                    ['class'=>'btn btn-success btn-sm rounded-pill',
                                        'data-method'=>'post'
                                    ]
                                ) ?>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5" class="text-center">

                        No patients assigned.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>