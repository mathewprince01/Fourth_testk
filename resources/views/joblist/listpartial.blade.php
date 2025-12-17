                        @foreach ($joblists as $joblist )
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$joblist->job_title}}</td>
                                <td>{{$joblist->budget}}</td>
                                <td>{{date_format(date_create($joblist->deadline),'d-M-Y')}}</td>
                                <td>{{$joblist->category}}</td>
                                <td>{{$joblist->client->name}}</td>
                                <td>{{$joblist->max_bids}}</td>
                                <td>{{$joblist->available_bids}}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{route('joblist.show',$joblist->id)}}" class="btn btn-warning">Summary</a>
                                    <a href="{{route('getBidList',$joblist->id)}}" class="btn btn-success">Bid list</a>
                                    <a href="{{route('joblist.edit',$joblist->id)}}" class="btn btn-info">Update</a>
                                    <form action="{{route('joblist.destroy',$joblist->id)}}" method="post" onsubmit="return confirm('Are You Sure to move trash?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
