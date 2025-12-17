<tr>
    <td>{{$joblist->job_id}}</td>
    <td>{{$joblist->job_title}}</td>
    <td>{{$joblist->budget}}</td>
    <td>{{Arr::join($joblist->skills,',')}}</td>
    <td>{{$joblist->job_type}}
        <input type="hidden" name="job_type" id="job_type" value="{{$joblist->job_type}}">
    </td>
    <td>{{$joblist->available_bids}}</td>
</tr>
