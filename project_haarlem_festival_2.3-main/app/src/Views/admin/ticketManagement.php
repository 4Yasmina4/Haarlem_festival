<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="container mt-4">  

<div class="row mb-3">
    <div class="col-md-4">
        <a href="/admin" class="btn btn-secondary shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-arrow-left"></i>&larr; Back to admin panel
        </a>
    </div>
    <div class="col-md-4">
        <input 
            type="text" 
            id="searchInput" 
            class="form-control"
            placeholder="Search session name...">        
    </div>
    <div class="col-md-4">
            <button 
            class="btn btn-success"
            data-bs-toggle="modal"
            data-bs-target="#createSessionModal">
            Create Session
            </button>

        </div>
</div>

<ul class="nav nav-tabs" id="eventTabs">
    <?php $first = true; ?>
    <?php foreach ($events as $eventName => $sessionsOfEvent): $safeId = 'event' . md5($eventName); ?>

    <li class="nav-item">
        <button
            class="nav-link <?= $first ? 'active' : '' ?>"
            data-bs-toggle="tab"
            data-bs-target="#<?= $safeId ?>">
            <?= $eventName ?>
        </button>
    </li>

    <?php $first = false; endforeach; ?>
</ul>

<div class="tab-content mt-3">
    <?php $first = true; ?>
    <?php foreach ($events as $eventName => $sessionsOfEvent): $safeId = 'event' . md5($eventName);?>

    <div class="tab-pane fade <?= $first ? 'show active' : '' ?>"
        id="<?= $safeId ?>">

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Start Time</th>
                    <th>Price</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($sessionsOfEvent as $session): ?>
                    <tr class="sessionRow">
                        <td class="sessionName">
                            <?= $session->getSessionName() ?>
                        </td>
                        <td>
                            <?= $session->getStartTime()->format('Y-m-d H:i') ?>
                        </td>
                        <td>
                            <?= $session->getPrice() ?>
                        </td>
                        <td>
                        <?= $session->getLocation() ?>
                        </td>
                        <td>
                            <button
                                class="btn btn-sm btn-primary editBtn"

                                data-id="<?= $session->getSessionId() ?>"
                                data-name="<?= $session->getSessionName() ?>"
                                data-description="<?= $session->getDescription() ?>"
                                data-start="<?= $session->getStartTime()->format('Y-m-d\TH:i') ?>"
                                data-end="<?= $session->getEndTime()->format('Y-m-d\TH:i') ?>"
                                data-location="<?= $session->getLocation() ?>"
                                data-price="<?= $session->getPrice() ?>"
                                data-capacity="<?= $session->getCapacity() ?>"
                                data-event-id="<?= $session->getEventId() ?>"

                                data-bs-toggle="modal"
                                data-bs-target="#editSessionModal">

                                Edit
                            </button>

                            <form method="POST" action="/admin/session/delete" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $session->getSessionId() ?>">

                                <button 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this session?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <?php $first = false; endforeach; ?>
</div>

<script>
    document.getElementById("searchInput").addEventListener("input", function(){

        const value = this.value.toLowerCase();

        document.querySelectorAll(".sessionRow").forEach(row => {

            const name = row.querySelector(".sessionName")
            .textContent
            .toLowerCase();

            row.style.display = name.includes(value) ? "" : "none";
        });
    });

    document.querySelectorAll(".editBtn").forEach(btn => {
        btn.addEventListener("click", function(){
            document.getElementById("editId").value = this.dataset.id;
            document.getElementById("editName").value = this.dataset.name;
            document.getElementById("editDescription").value = this.dataset.description;
            document.getElementById("editStart").value = this.dataset.start;
            document.getElementById("editEnd").value = this.dataset.end;
            document.getElementById("editLocation").value = this.dataset.location;
            document.getElementById("editPrice").value = this.dataset.price;
            document.getElementById("editCapacity").value = this.dataset.capacity;
            document.getElementById("editEventId").value = this.dataset.eventId;
        });
    });
</script>

<!-- Create session modal -->
<div class="modal fade" id="createSessionModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/session/create">

                <div class="modal-header">
                    <h5 class="modal-title">Create Session</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Session Name</label>
                        <input name="sessionName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="datetime-local" name="startTime" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Time</label>
                        <input type="datetime-local" name="endTime" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event ID</label>
                        <input type="number" name="eventId" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                    </button>
                    <button class="btn btn-success">
                    Create
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit session modal -->
<div class="modal fade" id="editSessionModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin/session/edit">

                <input type="hidden" name="sessionId" id="editId">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Session</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Session Name</label>
                        <input id="editName" name="sessionName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea id="editDescription" name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Time</label>
                        <input id="editStart" type="datetime-local" name="startTime" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Time</label>
                        <input id="editEnd" type="datetime-local" name="endTime" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input id="editLocation" name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input id="editPrice" type="number" step="0.01" name="price" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input id="editCapacity" type="number" name="capacity" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event ID</label>
                        <input id="editEventId" type="number" name="eventId" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                    </button>

                    <button class="btn btn-primary">
                    Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>