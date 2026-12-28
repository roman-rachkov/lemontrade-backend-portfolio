<template>
    <div class="card">
        <div class="card__img">
            <img :src="img" :alt="title">
        </div>
        <div class="card__header">
            <router-link to="#" class="card__title"><h3>{{ title }}</h3></router-link>
            <router-link to="/user" class="card__author">{{ author }}</router-link>
            <small class="card__published">{{ published.toLocaleString() }}</small>

        </div>
        <div class="card__body">
            <p class="card__content">{{ content }}</p>
            <div class="card__controls">
                <router-link to="#" class="card__control">Читать далее</router-link>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "BlogCardComponent",
    props: {
        img: {
            type: String,
            default() {
                return "https://via.placeholder.com/300"
            }
        },
        title: {
            type: String,
            default() {
                return "Заголовок";
            }
        },
        author: {
            type: String,
            default() {
                return "Admin";
            }
        }, content: {
            type: String,
            default() {
                return "Lorem ipsum dolor sit amet, consectetur adipisicing elit. A asperiores dignissimos earum eius nisi porro possimus suscipit veritatis! Earum id itaque maxime nemo nobis non omnis possimus quas repudiandae vero!Lorem ipsum dolor sit amet, consectetur adipisicing elit. A asperiores dignissimos earum eius nisi porro possimus suscipit veritatis! Earum id itaque maxime nemo nobis non omnis possimus quas repudiandae vero!Lorem ipsum dolor sit amet, consectetur adipisicing elit. A asperiores dignissimos earum eius nisi porro possimus suscipit veritatis! Earum id itaque maxime nemo nobis non omnis possimus quas repudiandae vero!";
            }
        },
        published: {
            type: Date,
            default() {
                return new Date(Date.now());
            }
        }

    }
}
</script>

<style scoped lang="scss">



</style>
