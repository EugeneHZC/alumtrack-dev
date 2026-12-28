@props(['lecturer'])

<tr>
    <td class="py-4 font-semibold">{{ $lecturer->name }}</td>
    <td class="py-4">{{ $lecturer->email }}</td>
    <td class="py-4">{{ $lecturer->phone_no }}</td>
    <td class="py-4 text-center">{{ $lecturer->ic_no }}</td>
    <td class="py-4 text-center text-slate-600">
        <div class="flex justify-evenly items-center">
            <button class="cursor-pointer delete-btn" data-id="{{ $lecturer->id }}" data-institution-id="{{ $lecturer->institutionRoles->first()->pivot->institution_id }}"><i
                    class="fa-solid fa-trash"></i></button>
        </div>
    </td>
</tr>