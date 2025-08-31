@if(auth()->check() && $notifications->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Notifications récentes</h3>
            <a href="{{ route('notifications.index') }}" class="text-sm text-[#7a6b5f] hover:text-[#6a5b4f] font-medium">
                Voir toutes
            </a>
        </div>
        
        <div class="space-y-3">
            @foreach($notifications as $notification)
                <div class="border border-gray-100 rounded-lg p-3 hover:bg-gray-50 transition-colors duration-200">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $notification->type_badge }}">
                                @switch($notification->type)
                                    @case('info')
                                        <i class="fas fa-info-circle text-sm"></i>
                                        @break
                                    @case('success')
                                        <i class="fas fa-check-circle text-sm"></i>
                                        @break
                                    @case('warning')
                                        <i class="fas fa-exclamation-triangle text-sm"></i>
                                        @break
                                    @case('error')
                                        <i class="fas fa-times-circle text-sm"></i>
                                        @break
                                    @case('promotion')
                                        <i class="fas fa-tag text-sm"></i>
                                        @break
                                    @case('product')
                                        <i class="fas fa-box text-sm"></i>
                                        @break
                                    @case('system')
                                        <i class="fas fa-cog text-sm"></i>
                                        @break
                                    @case('stock')
                                        <i class="fas fa-warehouse text-sm"></i>
                                        @break
                                    @default
                                        <i class="fas fa-bell text-sm"></i>
                                @endswitch
                            </span>
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900 mb-1">
                                <a href="{{ route('notifications.show', $notification) }}" class="hover:text-[#7a6b5f] transition-colors duration-200">
                                    {{ $notification->title }}
                                </a>
                            </h4>
                            <p class="text-xs text-gray-500 mb-2">
                                {{ Str::limit($notification->message, 80) }}
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                <a href="{{ route('notifications.show', $notification) }}" 
                                   class="text-xs text-[#7a6b5f] hover:text-[#6a5b4f] font-medium">
                                    Lire
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-200">
            <a href="{{ route('notifications.index') }}" 
               class="w-full inline-flex items-center justify-center px-4 py-2 bg-[#7a6b5f] text-white text-sm rounded-lg hover:bg-[#6a5b4f] transition-colors duration-200">
                <i class="fas fa-bell mr-2"></i>
                Voir toutes les notifications
            </a>
        </div>
    </div>
@endif