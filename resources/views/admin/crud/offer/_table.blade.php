@extends('admin.layouts.app')
@section('content')
    <!-- Start content -->
    <div class="content">
        <div class="container-fluid">
            <x-nav title="{{ __('offer.table_offer') }}" :search="$search" :permission="$permission" :route="$route" add="{{ __('offer.add_offer') }}" :import="''" />
            <x-alert />
            <!-- end page-title -->
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-30">
                        <div class="card-body">
                            <table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;!important;">
                                <thead>
                                <tr>
                                    <th>{{ __('offer.number') }}</th>
                                    <th>{{ __('offer.name') }}</th>
                                    <th>{{ __('offer.discount') }}</th>
                                    <th>{{ __('offer.created_at') }}</th>
                                    <th>{{ __('offer.actions') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @if($offers->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            <p style="font-size: 20px">{{ __('offer.no_offers') }}</p>
                                        </td>
                                    </tr>
                                @else
                                    @php
                                        $counter = ($offers->currentPage() - 1) * $offers->perPage() + 1;
                                    @endphp
                                    @foreach($offers as $offer)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $offer->name }}</td>
                                            <td>{{ $offer->discount }}</td>
                                            <td>{{ $offer->created_at->format('d / m / Y') }}</td>
                                            <td>
                                                <form id="delete-form-{{ $offer->id }}" method="POST" action="{{ route('dashboard.offers.destroy', $offer->id) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    @can('edit_offer')
                                                    <a href="{{ route('dashboard.offers.edit', $offer->id) }}" class="btn btn-info" style="border: none">{{ __('offer.edit') }}</a>
                                                    @endcan
                                                    @can('show_offer')
                                                    <a href="{{ route('dashboard.offers.show', $offer->id) }}" class="btn btn-warning" style="border: none">{{ __('offer.show') }}</a>
                                                    @endcan
                                                    @can('delete_offer')
                                                    <button type="button" class="btn btn-danger" style="border: none" onclick="confirmDelete({{ $offer->id }})">{{ __('offer.delete') }}</button>
                                                    @endcan

                                                </form>
                                            </td>
                                        </tr>
                                        @php
                                            $counter++;
                                        @endphp
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                            {{ $offers->onEachSide(5)->links() }}
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- content -->
    <script>
        function confirmDelete(id) {
            console.log('Confirm delete called for id:', id);
            Swal.fire({
                title: '{{ __('offer.confirm_title') }}',
                text: '{{ __('offer.confirm_text') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __('offer.confirm_delete') }}',
                cancelButtonText: '{{ __('offer.cancel') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection
