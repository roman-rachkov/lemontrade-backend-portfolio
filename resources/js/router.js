import vueRouter from 'vue-router';
import vue from 'vue';
import IndexPageComponent from "./components/pages/IndexPageComponent";
import UsersRegisterPageComponent from "./components/pages/UsersRegisterPageComponent";
import UsersLoginPageComponent from "./components/pages/UsersLoginPageComponent";
import UserProfilePageComponent from "./components/pages/profile/UserProfilePageComponent";
import EmailVerifyPageComponent from './components/pages/profile/EmailVerifyPageComponent';
import TrustManagmentPageComponent from "./components/pages/TrustManagmentPageComponent";
import LerningPageComponent from "./components/pages/LerningPageComponent";
import ShopPageComponent from "./components/pages/ShopPageComponent";
import ContactsPageComponent from "./components/pages/ContactsPageComponent";
import FAQPageComponent from "./components/pages/FAQPageComponent";
import MiningPageComponent from "./components/pages/MiningPageComponent";
import PrivacyPageComponent from "./components/pages/PrivacyPageComponent";
import TermsPageComponent from "./components/pages/TermsPageComponent";

vue.use(vueRouter);

const routes = [
    {
        path: '/',
        component: IndexPageComponent,
        name:'home'
    },{
        path: '/login',
        component: UsersLoginPageComponent,
        name: 'login'
    },{
        path: '/register/:hash?',
        component: UsersRegisterPageComponent,
        name: 'register'
    },{
        path: '/trust-management',
        component: TrustManagmentPageComponent,
        name: 'trust-management'
    },{
        path: '/learning',
        component: LerningPageComponent,
        name: 'learning'
    },{
        path: '/mining',
        component: MiningPageComponent,
        name: 'mining'
    },{
        path: '/shop',
        component: ShopPageComponent,
        name: 'shop'
    },{
        path: '/contacts',
        component: ContactsPageComponent,
        name: 'contacts'
    },{
        path: '/faq',
        component: FAQPageComponent,
        name: 'faq'
    },{
        path: '/profile',
        component: UserProfilePageComponent,
        name: 'profile'
    },{
        path: '/email/verify/:id/:hash',
        component: EmailVerifyPageComponent,
        name: 'verifyEmail'
    },{
        path: '/privacy-policy',
        component: PrivacyPageComponent,
        name: 'policy'
    },{
        path: '/terms-of-use',
        component: TermsPageComponent,
        name: 'terms'
    },{
        path: '/blog',
        component: EmailVerifyPageComponent,
        name: 'blog'
    }
];

export default new vueRouter({
    mode: "history",
    routes
});
