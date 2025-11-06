 @extends('layouts.master')
 @section('content')
     <div class="card mb-4">
         <div class="card-header">
             <h3 class="card-title">{{ $header }}</h3>
             <div class="card-tools">
                 <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                     <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                     <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                 </button>
                 <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                     <i class="bi bi-x-lg"></i>
                 </button>
             </div>
         </div>
         <div class="card-body">
             <table class="table table-bordered">
                 <thead>
                     <tr>
                         <th style="width: 10px">#</th>
                         <th>Task</th>
                         <th>Progress</th>
                         <th style="width: 40px">Label</th>
                     </tr>
                 </thead>
                 <tbody>
                     <tr>
                         <td>1.</td>
                         <td>Update software</td>
                         <td>
                             <div class="progress progress-xs">
                                 <div class="progress-bar progress-bar-danger" style="width: 55%">
                                 </div>
                             </div>
                         </td>
                         <td><span class="badge bg-danger">55%</span></td>
                     </tr>
                     <tr>
                         <td>2.</td>
                         <td>Clean database</td>
                         <td>
                             <div class="progress progress-xs">
                                 <div class="progress-bar bg-warning" style="width: 70%"></div>
                             </div>
                         </td>
                         <td><span class="badge bg-warning">70%</span></td>
                     </tr>
                     <tr>
                         <td>3.</td>
                         <td>Cron job running</td>
                         <td>
                             <div class="progress progress-xs progress-striped active">
                                 <div class="progress-bar bg-primary" style="width: 30%"></div>
                             </div>
                         </td>
                         <td><span class="badge bg-primary">30%</span></td>
                     </tr>
                     <tr>
                         <td>4.</td>
                         <td>Fix and squish bugs</td>
                         <td>
                             <div class="progress progress-xs progress-striped active">
                                 <div class="progress-bar bg-success" style="width: 90%"></div>
                             </div>
                         </td>
                         <td><span class="badge bg-success">90%</span></td>
                     </tr>
                 </tbody>
             </table>
             <!-- /.card -->
         </div>
     </div>
 @endsection
