import axios from "axios"

type Product = {
    id:number,
    name:string,
    description:string,
    quantity:number,
    category: string,
    price: number
}

export default function()
{
    const product = reactive<Partial<Product>>({})
    const productList = reactive<Product[]>([])

    async function addProduct()
    {
        await axios.post('http://localhost:8000/')
    }

    async function deleteProduct()
    {
        await axios.post('http://localhost:8000/')
    }

    async function fetchProducts()
    {
        const {data: _products} = await axios.get<Product[]>('http://localhost:8000/api/products')
        console.log(_products,'fetching....')
        _products.forEach(product => {
            productList.push(product)
        }); 
    }

    async function updateProduct(){
        await axios.post('http://localhost:8000/')
    }
    
    return
    {
        product,
        productList,
        addProduct,
        deleteProduct,
        fetchProducts,
        updateProduct
    }
}