@php(
    $title = "Розыгрыши"
)

<x-layouts.main title="{{ $title }}">
    <div>
        <x-ui.title.h-2 label="{{ $title }}" class="mt-6" />
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 mb-8">
            <div class="w-full">
                <div class="px-4 py-3 bg-white rounded-lg shadow-md h-full flex flex-col">
                    <x-ui.title.h-3 label="Новый розыгрыш"/>
                    <p class="text-sm text-gray-600 mb-4">
                        «Сделал репост» — участвуют те, кто сделал репост поста (репосты в личные сообщения ВК не показывает).
                        Только «Подписан на сообщество» — участвуют все подписчики.
                    </p>
                    <form action="{{ route('giveaway.draw') }}" method="POST" class="flex flex-col">
                        @csrf
                        <x-ui.form.input label="Ссылка на пост" placeholder="https://vk.com/wall-227476428_2744" required="required" type="text" name="post_url" value="{{ old('post_url') }}"/>
                        <x-ui.form.input label="Количество победителей" placeholder="1" required="required" type="number" name="winners_count" value="{{ old('winners_count', 1) }}" class="mt-4"/>

                        <span class="block text-sm text-gray-700 mt-4">Условия</span>
                        <input type="hidden" name="require_repost" value="0">
                        <label class="flex items-center gap-2 mt-2 text-sm text-gray-700">
                            <input type="checkbox" name="require_repost" value="1" class="w-4 h-4"
                                   @checked(old('require_repost', true))>
                            Сделал репост
                        </label>
                        <input type="hidden" name="require_member" value="0">
                        <label class="flex items-center gap-2 mt-2 text-sm text-gray-700">
                            <input type="checkbox" name="require_member" value="1" class="w-4 h-4"
                                   @checked(old('require_member', true))>
                            Подписан на сообщество
                        </label>

                        <x-ui.form.button label="Выбрать победителя" type="submit" class="mt-4" />
                    </form>
                </div>
            </div>

            @if($result)
                <div class="w-full">
                    <div class="px-4 py-3 bg-white rounded-lg shadow-md h-full flex flex-col text-sm text-gray-700">
                        <x-ui.title.h-3 label="{{ count($result['winners']) > 1 ? 'Победители' : 'Победитель' }}"/>
                        <ol class="space-y-3">
                            @foreach($result['winners'] as $winner)
                                <li class="flex items-center gap-3">
                                    @if($winner['photo'])
                                        <img src="{{ $winner['photo'] }}" alt="" class="w-12 h-12 rounded-full">
                                    @endif
                                    <div>
                                        <a href="https://vk.com/id{{ $winner['id'] }}" target="_blank" rel="noopener"
                                           class="font-medium text-base text-purple-600 hover:underline">{{ $winner['name'] }}</a>
                                        <span class="block text-xs text-gray-500">vk.com/id{{ $winner['id'] }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <dl class="space-y-2 mt-6 pt-4 border-t border-gray-200">
                            @if($result['require_repost'])
                                <div class="flex justify-between gap-4"><dt>Сделали репост</dt><dd>{{ $result['reposts_count'] }}</dd></div>
                                @if($result['require_member'])
                                    <div class="flex justify-between gap-4"><dt>Из них не подписаны</dt><dd>{{ $result['not_member_count'] }}</dd></div>
                                @endif
                            @endif
                            <div class="flex justify-between gap-4 font-medium"><dt>Участвовали в розыгрыше</dt><dd>{{ $result['eligible_count'] }}</dd></div>
                        </dl>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.main>
