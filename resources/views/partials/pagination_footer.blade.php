@if(isset($list) && $list instanceof \Illuminate\Pagination\AbstractPaginator)
<div class="laravel-pagination-footer">
  <div class="datatable-info">
    Showing {{ $list->firstItem() ?? 0 }} to {{ $list->lastItem() ?? 0 }} of {{ $list->total() }} entries
  </div>
  <div>
    {{ $list->onEachSide(1)->links('partials.pagination_links') }}
  </div>
</div>
@endif
