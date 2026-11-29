@if($products->count()>=1)
@foreach ($products as $product)
<tr>
    <td><input type="checkbox" class="form-check-input product-checkbox" value="{{$product->id}}"></td>
    <td><img src="{{asset($product->image)}}" alt="Product" width="50"></td>
    <td>{{$product->name}}</td>
    <td>{{get_seller_product_category($product->id)}}</td>
    <td>{{get_seller_product_price($product->id)}}</td>
    @if($product->product_type == "physical")
    <td>{{ $product->cost }}</td>
    <td>{{ $product->qty }}</td>    
    @else
    <td>{{ __('dashboard.no_cost') }}</td>
    <td>{{ __('dashboard.unlimited') }}</td>   
    @endif
    <td>{{$product->product_type}}</td>
    <td>{{seller_p_has_free_shipping($product->id)}}</td>
    <td><span class="badge bg-success">{{$product->status}}</span></td>
    <td>
        <button value="{{$product->id}}" class="btn btn-sm btn-info editproduct" data-bs-toggle="modal" data-bs-target="#editModal">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-danger delete-product" value="{{$product->id}}" data-id="{{$product->id}}">
            <i class="fas fa-trash"></i>
        </button>
    </td>
</tr>
@endforeach    
@else
<tr><td colspan="11" class="text-center">{{ __('dashboard.no_products_found') }}</td></tr> 
@endif