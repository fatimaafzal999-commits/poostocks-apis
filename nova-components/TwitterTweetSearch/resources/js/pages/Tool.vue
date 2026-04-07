<template>
    <div class="darkcoderse-tts">

        <Head title="Twitter Tweet Search" />

        <Heading class="mb-6">Twitter Tweet Search</Heading>

        <Card class="flex flex-col items-center justify-center gap-5" style="min-height: 300px">

            <div class="w-full px-5 my-4">
                <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
                <div class="relative">

                    <input type="search" id="default-search" v-model="query" class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search tweets..." required>
                    <button @click="fetchTweets" class="text-white absolute right-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
                </div>
            </div>

            <div class="w-full">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 px-5">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                Author
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Tweet
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Media
                            </th>
                            <th scope="col" class="px-6 py-3">
                                Date
                            </th>
                            <th scope="col" class="px-6 py-3">
                                <span class="sr-only">Action</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(tweet, index) in tweets" :key="index" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                <a :href="tweet?.user?.url">
                                    @{{ tweet?.user?.username }}
                                </a>
                            </th>
                            <td class="px-6 py-4">
                                {{ tweet?.rawContent }}
                            </td>
                            <td class="px-6 py-4">
                                <div v-for="photo in tweet?.media?.photos">
                                    <img class="w-20 h-20" :src="photo?.url" />
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                {{ tweet?.date }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a :href="tweet?.url" target="_blank" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Source</a>
                                <button type="button" @click="createPoostockTweet(index)" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Move</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Card>

        <div v-if="isMoodModalOpen" data-modal-backdrop="static" tabindex="-1" class="overflow-y-auto overflow-x-hidden fixed flex top-0 right-0 left-0 z-50 bg-black/50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                            Post Detail
                        </h3>
                        <button @click="closeMoodModal" type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="static-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="p-4 md:p-5 space-y-4">

                        <div v-if="selectedPost?.instruments?.length > 0" class="flex items-center p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <span class="sr-only">Info</span>
                            <div>
                                <span class="font-medium">Alert!</span> System detected some stocks tickers in the post, Please select mood for each ticker.
                            </div>
                        </div>

                        <p class="text-black dark:text-white">{{ selectedPost?.description }}</p>

                        <div class="max-h-[400px] w-full overflow-auto">
                            <div v-for="instrument in selectedPost?.instruments" class="mb-3">
                                <label :for="'instmood_' + index"  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select mood for ${{ instrument.ticker }}</label>
                                <select @change="saveSelectedMood(instrument.ticker, $event.target.value)" :id="'instmood_' + index" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="-">-- select --</option>
                                    <option :selected="instrument.sentiment === mood.name" v-for="mood in selectedPost?.badges" :key="mood.id" :value="mood.id">
                                        {{ mood.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <button type="button" @click="savePoostockTweet" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">Move Post</button>


                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    data() {
        return {
            tweets: [],
            query: '',
            isMoodModalOpen: false,
            selectedPost: {},
            selectedPostIndex: 0,
            selectedMoods: [],
        };
    },
    mounted() {

    },

    methods: {
        async searchTweets() {
            try {
                Nova.request().get('/nova-vendor/twitter-tweet-search/get-list')
                    .then(response => {
                        console.log(response.data);
                        // vue.countries = response.data.countries;
                        // vue.states = response.data.states;
                    });
                // Handle the response data (update your component's data or perform any other actions)
                // console.log(data);
            } catch (error) {
                console.error("Error fetching tweets:", error);
            }
        },

        async closeMoodModal() {
            this.isMoodModalOpen = false;
        },

        async saveSelectedMood(instrument, moodId) {
            // Push the selected mood to the array
            this.selectedMoods.push({ instrument, moodId });
        },

        async savePoostockTweet() {
            let tweet = this.tweets.find((tweet, index) => index === this.selectedPostIndex);
            tweet.moods = this.selectedMoods;

            try {
                Nova.request().post('/nova-vendor/twitter-tweet-search/create-poostock-tweet', tweet).then(response => {
                    if (response.status === 200) {
                        Nova.success(response.data.message);
                        this.isMoodModalOpen = false;
                    }
                    else {
                        Nova.error(response.data.message);
                    }
                })
            } catch (error) {
                console.error("Error fetching tweets:", error);
            }
        },

        async createPoostockTweet(tweetIndex) {
            this.isMoodModalOpen = true;
            this.selectedPostIndex = tweetIndex;
            this.selectedMoods = [];

            let tweet = this.tweets.find((tweet, index) => index === tweetIndex);
            try {
                Nova.request().post('/nova-vendor/twitter-tweet-search/get-tweet-detail', tweet).then(response => {
                    if (response.status === 200) {
                        console.log(response.data);
                        this.selectedPost = response.data;
                        Nova.success(response.data.message);
                    }
                    else {
                        Nova.error(response.data.message);
                    }
                })
            } catch (error) {
                console.error("Error fetching tweets:", error);
            }
        },

        async fetchTweets() {
            let payload = {
                query: this.query
            };

            try {
                Nova.request().post('/nova-vendor/twitter-tweet-search/fetch-tweets', payload).then(response => {
                    console.log(response.data);
                    this.tweets = response.data;
                })
            } catch (error) {
                console.error("Error fetching tweets:", error);
            }
        },
    },
}
</script>

<style>
/* Scoped Styles */
</style>
