import axios from 'axios'

export default function ()
{
    const users = reactive<[]>([])

    async function fetchUsers()
    {
        const {data: _users} = await axios.get<{
            
        }>('http://localhost:8000/api/users')
        
        console.log(_users,'fetching....')
        _users.forEach(user => {
            users.push(user)
        });
    }
    
    return {
        users,
        fetchUsers
    }
}