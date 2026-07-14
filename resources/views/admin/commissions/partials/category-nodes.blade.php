@foreach($categoryTree->get($parentId, collect()) as $category)
    @php
        $children = $categoryTree->get(
            (int) $category->id,
            collect()
        );

        $products = $categoryProducts->get(
            (int) $category->id,
            collect()
        );

        $hasContent =
            $children->isNotEmpty() ||
            $products->isNotEmpty();

        $isActive =
            (string) $categoryId === (string) $category->id;
    @endphp

    <div
        class="cm-cat-node"
        data-category-node="{{ $category->id }}"
        data-category-name="{{ mb_strtolower($category->name) }}"
    >
        <div
            class="cm-cat-row"
            style="--cm-cat-level: {{ $level }}"
        >
            @if($hasContent)
                <button
                    type="button"
                    class="cm-cat-toggle"
                    aria-label="Xổ nhóm {{ $category->name }}"
                    aria-expanded="false"
                >
                    ›
                </button>
            @else
                <span class="cm-cat-spacer"></span>
            @endif

            <a
                class="cm-cat-link {{ $isActive ? 'active' : '' }}"
                href="{{ route('admin.commissions.index', [
                    'view' => 'product',
                    'rule_id' => optional($activeRule)->id,
                    'category_id' => $category->id,
                ]) }}"
            >
                {{ $category->name }}
            </a>
        </div>

        @if($hasContent)
            <div
                class="cm-cat-children"
                hidden
            >
                @if($children->isNotEmpty())
                    @include(
                        'admin.commissions.partials.category-nodes',
                        [
                            'categoryTree' => $categoryTree,
                            'categoryProducts' => $categoryProducts,
                            'parentId' => (int) $category->id,
                            'level' => $level + 1,
                            'categoryId' => $categoryId,
                            'activeRule' => $activeRule,
                            'q' => $q,
                        ]
                    )
                @endif

                @foreach($products as $product)
                    <div
                        class="cm-cat-row cm-product-row"
                        style="--cm-cat-level: {{ $level + 1 }}"
                        data-product-name="{{ mb_strtolower(($product->code ?? '') . ' ' . $product->name) }}"
                    >
                        <span class="cm-cat-spacer"></span>

                        <a
                            class="cm-cat-link cm-product-link {{
                                ($q === ($product->code ?? ''))
                                    ? 'active'
                                    : ''
                            }}"
                            title="{{ $product->name }}"
                            href="{{ route('admin.commissions.index', [
                                'view' => 'product',
                                'rule_id' => optional($activeRule)->id,
                                'category_id' => $category->id,
                                'q' => $product->code ?: $product->name,
                            ]) }}"
                        >
                            <span class="cm-product-bullet">•</span>
                            <span>{{ $product->name }}</span>
                            @if(!empty($product->code))
                                <small>{{ $product->code }}</small>
                            @endif
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endforeach
