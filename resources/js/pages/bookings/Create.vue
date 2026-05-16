<script setup lang="ts">
import { Head, Form } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { store as bookingStore } from '@/routes/bookings';
import { show as roomShow } from '@/routes/rooms';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

const props = defineProps<{
    room: {
        id: number;
        name: string;
        price_per_hour: number;
        capacity: number;
        required_options: { id: number; name: string; price: number; image_url: string | null }[];
        additional_options: { id: number; name: string; price: number; image_url: string | null }[];
        booked_slots: { starts_at: string; ends_at: string }[];
    };
}>();

const now = new Date();
const todayStr = now.toISOString().slice(0, 10);
const currentHour = now.getHours();

const startDate = ref('');
const startHour = ref(Math.min(currentHour + 1, 23));
const durationHours = ref(1);
const selectedAdditionalIds = ref<number[]>([]);

const minHour = computed(() => (startDate.value === todayStr ? currentHour + 1 : 0));

watch(startDate, () => {
    if (startHour.value < minHour.value) {
        startHour.value = minHour.value;
    }
});

const startsAt = computed(() => {
    if (!startDate.value) return '';
    return `${startDate.value}T${startHour.value.toString().padStart(2, '0')}:00`;
});

const endsAt = computed(() => {
    if (!startsAt.value) return '';
    const d = new Date(startsAt.value);
    d.setHours(d.getHours() + durationHours.value);
    return `${d.getFullYear()}-${(d.getMonth() + 1).toString().padStart(2, '0')}-${d.getDate().toString().padStart(2, '0')}T${d.getHours().toString().padStart(2, '0')}:00`;
});

const endsAtDisplay = computed(() => {
    if (!endsAt.value) return '';
    const d = new Date(endsAt.value);
    const day = d.getDate().toString().padStart(2, '0');
    const month = (d.getMonth() + 1).toString().padStart(2, '0');
    const hour = d.getHours().toString().padStart(2, '0');
    return `${day}.${month} ${hour}:00`;
});

const requiredIds = computed(() => props.room.required_options.map(o => o.id));

const totalPrice = computed(() => {
    const optionsCost = props.room.additional_options
        .filter(o => selectedAdditionalIds.value.includes(o.id))
        .reduce((sum, o) => sum + o.price, 0);
    return props.room.price_per_hour * durationHours.value + optionsCost;
});

function hourLabel(h: number): string {
    if (h === 1) return 'час';
    if (h >= 2 && h <= 4) return 'часа';
    return 'часов';
}

function toggleAdditional(id: number) {
    const idx = selectedAdditionalIds.value.indexOf(id);
    if (idx === -1) selectedAdditionalIds.value.push(id);
    else selectedAdditionalIds.value.splice(idx, 1);
}

function isSlotBooked(): boolean {
    if (!startsAt.value || !endsAt.value) return false;
    return props.room.booked_slots.some(slot => {
        const s = new Date(startsAt.value).getTime();
        const e = new Date(endsAt.value).getTime();
        const ss = new Date(slot.starts_at).getTime();
        const se = new Date(slot.ends_at).getTime();
        return s < se && e > ss;
    });
}

const selectClass = 'w-full rounded-xl border border-purple-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200';
</script>

<template>
    <Head :title="`Бронирование: ${room.name}`" />

    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-900">Бронирование</h1>
            <p class="mt-1 text-purple-500">{{ room.name }}</p>
        </div>

        <Form
            v-bind="bookingStore.form()"
            v-slot="{ errors, processing }"
            class="space-y-6"
        >
            <input type="hidden" name="room_id" :value="room.id" />
            <input type="hidden" name="starts_at" :value="startsAt" />
            <input type="hidden" name="ends_at" :value="endsAt" />
            <input
                v-for="id in requiredIds" :key="'req-' + id"
                type="hidden" name="option_ids[]" :value="id"
            />
            <input
                v-for="id in selectedAdditionalIds" :key="'add-' + id"
                type="hidden" name="option_ids[]" :value="id"
            />

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-5">
                <!-- Date -->
                <div class="grid gap-2">
                    <Label for="start_date">Дата</Label>
                    <Input
                        id="start_date"
                        type="date"
                        :min="todayStr"
                        v-model="startDate"
                        required
                    />
                    <InputError :message="errors.starts_at" />
                </div>

                <!-- Hour + Duration -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="start_hour">Начало</Label>
                        <select id="start_hour" v-model="startHour" :class="selectClass">
                            <option
                                v-for="h in 24"
                                :key="h - 1"
                                :value="h - 1"
                                :disabled="startDate === todayStr && h - 1 < minHour"
                            >
                                {{ (h - 1).toString().padStart(2, '0') }}:00
                            </option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label for="duration_hours">Продолжительность</Label>
                        <select id="duration_hours" v-model="durationHours" :class="selectClass">
                            <option v-for="h in 24" :key="h" :value="h">
                                {{ h }} {{ hourLabel(h) }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- End time hint -->
                <p v-if="startDate" class="text-sm text-purple-400">
                    Окончание: {{ endsAtDisplay }}
                </p>

                <div v-if="startDate && isSlotBooked()" class="rounded-xl bg-red-50 p-3 text-sm text-red-600">
                    ⚠️ Выбранное время пересекается с существующей бронью
                </div>

                <div class="grid gap-2">
                    <Label for="people_count">Количество человек</Label>
                    <Input
                        id="people_count"
                        name="people_count"
                        type="number"
                        min="1"
                        :max="room.capacity"
                        placeholder="1"
                        required
                    />
                    <p class="text-xs text-purple-400">Максимум {{ room.capacity }} человек</p>
                    <InputError :message="errors.people_count" />
                </div>

                <div class="grid gap-2">
                    <Label for="notes">Примечания (необязательно)</Label>
                    <textarea
                        id="notes" name="notes"
                        placeholder="Любые пожелания..."
                        rows="3"
                        class="resize-none rounded-xl border border-purple-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 w-full"
                    ></textarea>
                    <InputError :message="errors.notes" />
                </div>
            </div>

            <!-- Required options -->
            <div v-if="room.required_options.length" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-3">
                <h2 class="font-semibold text-purple-900">Включено в стоимость</h2>
                <div v-for="opt in room.required_options" :key="opt.id"
                    class="flex items-center gap-3 rounded-xl bg-purple-50 px-3 py-3">
                    <img v-if="opt.image_url" :src="opt.image_url" :alt="opt.name" class="h-10 w-10 shrink-0 rounded-lg object-cover" />
                    <span v-else class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-purple-600">✓</span>
                    <span class="flex-1 text-purple-900">{{ opt.name }}</span>
                    <span class="text-sm text-purple-500">включено</span>
                </div>
            </div>

            <!-- Additional options -->
            <div v-if="room.additional_options.length" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-3">
                <h2 class="font-semibold text-purple-900">Дополнительные опции</h2>
                <div
                    v-for="opt in room.additional_options"
                    :key="opt.id"
                    @click="toggleAdditional(opt.id)"
                    class="flex cursor-pointer items-center gap-3 rounded-xl px-3 py-3 ring-1 transition-all"
                    :class="selectedAdditionalIds.includes(opt.id)
                        ? 'ring-purple-500 bg-purple-50'
                        : 'ring-purple-100 hover:ring-purple-200'"
                >
                    <img v-if="opt.image_url" :src="opt.image_url" :alt="opt.name" class="h-10 w-10 shrink-0 rounded-lg object-cover" />
                    <span v-else class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-purple-50">+</span>
                    <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-md border-2 transition-colors"
                        :class="selectedAdditionalIds.includes(opt.id) ? 'border-purple-600 bg-purple-600' : 'border-purple-300'">
                        <svg v-if="selectedAdditionalIds.includes(opt.id)" class="h-3 w-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span class="flex-1 text-purple-900">{{ opt.name }}</span>
                    <span class="font-semibold text-purple-700">+{{ opt.price }} ₽</span>
                </div>
            </div>

            <!-- Price summary -->
            <div class="rounded-2xl bg-purple-600 p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-purple-200">Стоимость места</div>
                        <div class="text-3xl font-bold">{{ totalPrice }} ₽</div>
                    </div>
                    <div class="text-sm text-purple-200">
                        {{ room.price_per_hour }} ₽/час · {{ durationHours }} {{ hourLabel(durationHours) }}
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <Button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700" :disabled="processing">
                    <Spinner v-if="processing" />
                    Забронировать
                </Button>
                <a :href="roomShow(room)" class="flex items-center rounded-xl border border-purple-200 px-5 py-2.5 text-sm font-medium text-purple-600 hover:bg-purple-50">
                    Отмена
                </a>
            </div>
        </Form>
    </div>
</template>
