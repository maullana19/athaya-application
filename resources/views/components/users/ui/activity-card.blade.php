<section class="py-3 px-1">

    <div x-data="{
        activities: [
            { id: 1, title: 'Upacara Bendera', date: '02-09-2025', desc: 'Kegiatan rutin setiap hari Senin pagi.' },
            { id: 2, title: 'Lomba Cerdas Cermat', date: '10-09-2025', desc: 'Kompetisi antar kelas untuk mengasah pengetahuan umum.' },
            { id: 3, title: 'Praktek Sains', date: '15-09-2025', desc: 'Eksperimen sederhana di laboratorium IPA.' },
            { id: 4, title: 'Class Meeting', date: '20-09-2025', desc: 'Pertandingan olahraga antar kelas.' },
        ]
    }" class="overflow-x-auto">
        <div class="flex space-x-4 pb-4">
            <template x-for="activity in activities" :key="activity.id">
                <div class="min-w-[250px] p-4 bg-white shadow rounded-xl border hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <h3 class="font-semibold text-gray-900" x-text="activity.title"></h3>
                        <span class="text-sm text-gray-500" x-text="activity.date"></span>
                    </div>
                    <p class="mt-2 text-gray-600 text-sm line-clamp-3" x-text="activity.desc"></p>
                </div>
            </template>
        </div>
    </div>
</section>
