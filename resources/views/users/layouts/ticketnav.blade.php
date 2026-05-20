<style>
/* General Sidebar Styling */
.main-sidebar {
    background-color: #f8f9fa;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    padding: 15px;
}

.panel-sidebar {
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
}

.panel-heading {
    background-color: #f8f9fa;
    padding: 10px 15px;
    border-bottom: 1px solid #ddd;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}

.panel-title {
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

.list-group-item {
    padding: 10px 15px;
    border: none;
    border-bottom: 1px solid #eee;
    font-size: 14px;
    color: #555;
}

.list-group-item:last-child {
    border-bottom: none;
}

.title {
    font-weight: bold;
    color: #333;
}

.label {
    padding: 3px 6px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

.requestor-type-owner {
    background-color: #28a745;
    color: #fff;
}

/* Buttons */
.btn {
    font-size: 14px;
    padding: 5px 10px;
    border-radius: 4px;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}

.btn-default {
    background-color: #f8f9fa;
    border-color: #ddd;
}

/* Input Group */
.input-group {
    margin-bottom: 10px;
}

.input-email {
    border-radius: 4px;
    border: 1px solid #ddd;
    padding: 5px 10px;
}

/* Alert */
.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 12px;
}
</style>
<div class="col-md-3 mt-4">
    <div class="dashboard-sidebars" id="dashboardSidebarss">

    <div class="sidebar sidebar-primary">
        <!-- Ticket Information Panel -->
        <div menuitemname="Ticket Information" class="panel panel-sidebar panel-styled-group panel-ticket-information">
            <div class="panel-heading">
                <h5 class="panel-title">
                    <i class="fas fa-ticket-alt"></i>&nbsp;Ticket Information
                </h5>
            </div>
            <div class="list-group">
                <!-- Requestor -->
                <div menuitemname="Requestor" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Requestor">
                    <span class="title">Requestor</span><br>
                    <span class="ticket-requestor-name">{{ Auth::user()->name }}</span>
                </div>
                <!-- Department -->
                <div menuitemname="Department" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Department">
                    <span class="title">Department</span><br>
                    <span class="value">Technical Support</span>
                </div>
                {{-- @if (!empty($ticketsData['data'][0]['solve_by']))
                    <div menuitemname="Requestor Type" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Requestor_Type">
                        <span class="title">Solved By</span><br>
                        <span class="value">{{ $ticketsData['data'][0]['solve_by'] }}</span>
                    </div>
                @endif --}}


                <!-- Date Opened -->
                <div menuitemname="Date Opened" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Date_Opened">
                    <span class="title">Opened</span><br>
                    <span class="value">{{ \Carbon\Carbon::parse($ticketsData['data']['0']['complaints_rcv_date'])->format('d M Y H:i A') }} </span>
                </div>
                <!-- Last Updated -->
                <div menuitemname="Last Updated" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Last_Updated">
                    <span class="title">Last Updated</span><br>
                    <span class="value">{{ \Carbon\Carbon::parse($ticketsData['data'][0]['update_date'])->diffForHumans() }}

                </span>
                </div>
                <!-- Priority -->
                <div menuitemname="Priority" class="list-group-item ticket-details-children" id="Primary_Sidebar-Ticket_Information-Priority">
                    <span class="title">Status</span><br>
                    <span style="color: #000; padding: 8px 20px; font-size: 13px;" class="badge bg-{{  $ticketsData['data']['0']['status']  == 'Solved' ? 'success' : ( $ticketsData['data']['0']['status']  == 'Pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst(str_replace('_', ' ',  $ticketsData['data']['0']['status'] )) }}
                                        </span>
                    {{-- <span class="label status-closed">Closed</span> --}}
                </div>
            </div>

        </div>
    </div>
    <!-- Panel Footer with Buttons -->
    <div class="panel-footer clearfix pb-4">
        <div class="row">
            
            @if ($ticketsData['data'][0]['status'] != 'Solved' )
                {{-- <div class="col-6 col-xs-6 col-button-left">
                    <button href="" class="btn btn-success btn-sm btn-block" onclick="document.getElementById('replyForm').scrollIntoView({ behavior: 'smooth' });">
                        <i class="fas fa-reply"></i> Reply
                    </button>
                </div> --}}
                <div class="col-12 col-xs-12 col-button-right">
                <a href="{{ $ticketsData['data'][0]['status'] == 'Solved' ? '#' : route('user.closeTicket', $ticketsData['data'][0]['id']) }}"
                class="btn btn-danger btn-sm btn-block {{ $ticketsData['data'][0]['status'] == 'Solved' ? 'disabled' : '' }}"
                @if($ticketsData['data'][0]['status'] == 'Solved') aria-disabled="true" @endif>
                    <i class="fas fa-times"></i> Close Ticket
                </a>

            </div>
            @else
            <div class="col-12 col-xs-12 col-button-left">
                <a class="btn btn-success btn-sm btn-block {{ $ticketsData['data'][0]['status'] == 'Pending' ? 'disabled' : '' }}" 
                href="{{ $ticketsData['data'][0]['status'] == 'Solved' ? route('user.reopenTicket', $ticketsData['data'][0]['id']) : '#' }}" 
                @if($ticketsData['data'][0]['status'] == 'Solved') aria-disabled="true" @endif>
                    <i class="fas fa-pencil-alt"></i> Re Open Ticket
                </a>
            </div>
            @endif
            
        </div>
    </div>

    {{-- <div class="sidebar sidebar-secondary">
        <div menuitemname="Attachments" class="panel panel-sidebar panel-styled-group panel-ticket-attachments">
            <div class="panel-heading">
                <h5 class="panel-title">
                    <i class="far fa-file"></i>&nbsp;Attachments
                </h5>
            </div>
            <div class="list-group">
                <a menuitemname="image_2024-10-26_224410325.png" href="/dl.php?type=a&amp;id=15369&amp;i=0" class="list-group-item attachment-item" id="Secondary_Sidebar-Attachments-image_2024-10-26_224410325.png">
                    <i class="ls ls-download"></i>image_2024-10-26_224410325.png
                </a>
            </div>
        </div>
    </div> --}}


</div>
</div>
