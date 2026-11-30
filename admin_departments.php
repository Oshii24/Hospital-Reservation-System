<?php
// admin_departments.php - add, edit and delete departments

require_once 'includes/language.php';

$page_title = t('departments');
require 'includes/header.php';
?>

<h2 class="mb-4"><?= t('departments') ?></h2>

<div class="row g-4">

    <!-- Left: Add / Edit form -->
    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-body">

                <h5><?= t('add_department') ?></h5>

                <form method="POST" action="admin_departments.php">

                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">

                    <div class="mb-3">

                        <label class="form-label" for="name">
                            <?= t('name') ?>
                        </label>

                        <input
                            class="form-control"
                            id="name"
                            name="name"
                            required
                            minlength="2"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label" for="description">
                            <?= t('description') ?>
                        </label>

                        <textarea
                            class="form-control"
                            id="description"
                            name="description"
                            rows="3"
                        ></textarea>

                    </div>

                    <button class="btn btn-primary" type="submit">
                        <?= t('add') ?>
                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- Right: List of departments -->
    <div class="col-lg-8">

        <div class="table-responsive">

            <table class="table table-striped bg-white align-middle">

                <thead class="table-dark">

                    <tr>
                        <th><?= t('name') ?></th>
                        <th><?= t('description') ?></th>
                        <th><?= t('doctors') ?></th>
                        <th></th>
                    </tr>

                </thead>

                <tbody>

                    <!-- Sample departments -->

                    <tr>

                        <td>Cardiology</td>

                        <td><?= t('cardiology_description') ?></td>

                        <td>1</td>

                        <td class="text-nowrap">

                            <a
                                href="admin_departments.php?edit=2"
                                class="btn btn-sm btn-outline-primary"
                            >
                                <?= t('edit') ?>
                            </a>

                            <form
                                method="POST"
                                action="admin_departments.php"
                                class="d-inline"
                            >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="delete"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="2"
                                >

                                <button
                                    class="btn btn-sm btn-danger"
                                    type="submit"
                                >
                                    <?= t('delete') ?>
                                </button>

                            </form>

                        </td>

                    </tr>


                    <tr>

                        <td>Pediatrics</td>

                        <td><?= t('pediatrics_description') ?></td>

                        <td>1</td>

                        <td class="text-nowrap">

                            <a
                                href="admin_departments.php?edit=3"
                                class="btn btn-sm btn-outline-primary"
                            >
                                <?= t('edit') ?>
                            </a>

                            <form
                                method="POST"
                                action="admin_departments.php"
                                class="d-inline"
                            >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="delete"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="3"
                                >

                                <button
                                    class="btn btn-sm btn-danger"
                                    type="submit"
                                >
                                    <?= t('delete') ?>
                                </button>

                            </form>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require 'includes/footer.php'; ?>