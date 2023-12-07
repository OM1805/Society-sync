import { useEffect,useState } from "react";
function UseEffect(){
    const[load,setload]=useState(0);
    useEffect(()=>{
        console.log('useeffect called..');
        setTimeout(()=>{
            setcount((count)=>count+1);
        },1000);
    },[count]);
        
    return(
        <>
            <h1>{count}</h1>
            {/* <button onClick={()=>setcount(count+1)}>increment</button>         */}
        </>
    )
    
}export default UseEffect;
