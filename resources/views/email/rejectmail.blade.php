<x-mail::message>
# Hi **{{$freelancer_name}}**

# Your bid was Rejected,
# Please Try next time.

{{--
<x-mail::button :url="''">
Button Text
</x-mail::button> --}}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
