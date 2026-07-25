<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Enquiry Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

<div class="app-wrap">
    <header class="app-header">
        <div class="brand-block">
            <div class="brand-icon">ET</div>
            <div>
                <h1 class="brand-title">Enquiry Tracker</h1>
                <p class="brand-sub">Reference UI — replicate structure &amp; behaviour</p>
            </div>
        </div>
        <button type="button" class="btn btn-primary-dark" data-bs-toggle="modal" data-bs-target="#newEnquiryModal">
            + New Enquiry
        </button>
    </header>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-number" id="statNew">0</div>
            <div class="stat-label"><span class="dot dot-new"></span> New</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="statContacted">0</div>
            <div class="stat-label"><span class="dot dot-contacted"></span> Contacted</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" id="statClosed">0</div>
            <div class="stat-label"><span class="dot dot-closed"></span> Closed</div>
        </div>
    </div>

    <div class="toolbar">
        <div class="search-wrap">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input type="text" class="search-input" id="searchInput" placeholder="Search by name or email...">
        </div>
        <button type="button" class="btn-export" id="exportBtn" title="Export CSV">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10 9 9 9 8 9"></polyline>
            </svg>
        </button>
        <div class="filter-group">
            <button type="button" class="filter-btn active" data-status="All">All</button>
            <button type="button" class="filter-btn" data-status="New">New</button>
            <button type="button" class="filter-btn" data-status="Contacted">Contacted</button>
            <button type="button" class="filter-btn" data-status="Closed">Closed</button>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="enquiry-table">
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="enquiryTableBody">
                    <tr class="empty-row">
                        <td colspan="5">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="newEnquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">New Enquiry</h5>
                    <p class="modal-sub">Fields marked are validated before submit — match this on both client and server.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="enquiryForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="fieldName">Full name</label>
                        <input type="text" class="form-control" id="fieldName" placeholder="e.g. Ritika Sharma">
                        <div class="invalid-feedback" id="errName"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="fieldEmail">Email</label>
                        <input type="email" class="form-control" id="fieldEmail" placeholder="e.g. ritika@example.com">
                        <div class="invalid-feedback" id="errEmail"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="fieldPhone">Phone</label>
                        <input type="text" class="form-control" id="fieldPhone" placeholder="e.g. 98765 43210">
                        <div class="invalid-feedback" id="errPhone"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="fieldMessage">Message</label>
                        <textarea class="form-control" id="fieldMessage" rows="3" placeholder="What are they enquiring about?"></textarea>
                        <div class="invalid-feedback" id="errMessage"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-save" id="saveBtn">Save enquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
