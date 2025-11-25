<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <h4>SonicMail Dashboard</h4>
            <p>Quick overview and recent campaigns</p>
            <?php if (!empty($campaigns)) : ?>
                <ul>
                    <?php foreach ($campaigns as $c) : ?>
                        <li><?php echo html_escape($c['name']); ?> — <?php echo html_escape($c['status']); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else : ?>
                <p>No campaigns yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php init_tail(); ?>
