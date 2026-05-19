<!DOCTYPE html>
<html>
<head>

    <title>Mini Support Ticket System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(to right, #eef2f3, #dfe9f3);
        }

        .container-box{
            max-width:1100px;
            margin:auto;
            padding:20px;
        }

        .card{
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform: translateY(-2px);
        }

    </style>

</head>

<body>

<div class="container-box">

    <h2 class="mb-4 text-center fw-bold">
        🎫 Mini Support Ticket System
    </h2>

    <div class="card p-4 mb-4">

        <h5 class="mb-3">Raise Ticket</h5>

        <form method="post" action="<?= base_url('ticket/store') ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <input type="text"
                           name="customer_name"
                           class="form-control"
                           placeholder="Customer Name"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <input type="text"
                           name="mobile"
                           class="form-control"
                           placeholder="Mobile"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <input type="text"
                           name="issue_title"
                           class="form-control"
                           placeholder="Issue Title"
                           required>
                </div>

                <div class="col-md-6 mb-3">

                    <select name="priority"
                            class="form-select"
                            required>

                        <option value="">Select Priority</option>

                        <option>High</option>

                        <option>Medium</option>

                        <option>Low</option>

                    </select>

                </div>

                <div class="col-12 mb-3">

                    <textarea name="description"
                              class="form-control"
                              placeholder="Description"
                              rows="3"
                              required></textarea>

                </div>

            </div>

            <div class="text-center">

                <button class="btn btn-primary px-4">
                    Raise Ticket
                </button>

            </div>

        </form>

    </div>

    <div class="card p-4">

        <h5 class="mb-3">Ticket List</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>

                        <th>Name</th>

                        <th>Issue</th>

                        <th>Priority</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach($tickets as $t): ?>

                    <tr>

                        <td>
                            <strong>
                                <?= esc($t['customername']) ?>
                            </strong>

                            <br>

                            <small class="text-muted">
                                <?= esc($t['mobiile']) ?>
                            </small>
                        </td>

                        <td>

                            <strong>
                                <?= esc($t['issue_title']) ?>
                            </strong>

                            <br>

                            <small class="text-muted">
                                <?= esc($t['description']) ?>
                            </small>

                        </td>

                        <td>

                            <?php if($t['priority'] == 'High'): ?>

                                <span class="badge bg-danger p-2">
                                    High
                                </span>

                            <?php elseif($t['priority'] == 'Medium'): ?>

                                <span class="badge bg-warning text-dark p-2">
                                    Medium
                                </span>

                            <?php else: ?>

                                <span class="badge bg-success p-2">
                                    Low
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                        <?php if($t['status'] == 'Completed'): ?>

                            <span class="badge bg-success p-2">
                                Completed
                            </span>

                        <?php else: ?>

                            <form method="post"
                                  action="<?= base_url('ticket/status/'.$t['id']) ?>">

                                <div class="d-flex gap-2">

                                    <select name="status"
                                            class="form-select">

                                        <option <?= $t['status'] == 'Pending' ? 'selected' : '' ?>>
                                            Pending
                                        </option>

                                        <option <?= $t['status'] == 'In Progress' ? 'selected' : '' ?>>
                                            In Progress
                                        </option>

                                        <option <?= $t['status'] == 'Completed' ? 'selected' : '' ?>>
                                            Completed
                                        </option>

                                    </select>

                                    <button type="submit"
                                            class="btn btn-primary btn-sm">
                                        Update
                                    </button>

                                </div>

                            </form>

                        <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="text-center mt-4 mb-3 text-muted">
        Developed using CodeIgniter 4
    </div>

</div>

</body>
</html>